<?php

namespace App\Controllers;

// Forzamos la carga de Composer para que reconozca el SDK de Mercado Pago
if (is_file(ROOTPATH . 'vendor/autoload.php')) {
    require_once ROOTPATH . 'vendor/autoload.php';
}

use App\Models\DonacionModel;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;
use MercadoPago\MercadoPagoConfig;

class Donaciones extends BaseController
{
    private DonacionModel $donaciones;
    private \Config\Donaciones $config;

    public function __construct()
    {
        $this->donaciones = new DonacionModel();
        $this->config     = config('Donaciones');
    }

    private function iniciarMercadoPago(): void
    {
        MercadoPagoConfig::setAccessToken((string) env('MP_ACCESS_TOKEN'));
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL); // solo para probar
    }

    // GET /donar
    public function index()
    {
        return view('donaciones/Donacionindex', [
            'config'  => $this->config,
            'total'   => $this->donaciones->totalRecaudado(),
            'ultimas' => $this->donaciones->ultimasAprobadas(),
        ]);
    }

    // Lee el monto que eligió el usuario y lo devuelve como número.
    // Devuelve null si el dato no sirve.
    private function leerMonto(): ?float
    {
        $opcion = (string) $this->request->getPost('opcion');

        if ($opcion === 'otro') {
            $texto = (string) $this->request->getPost('monto_libre');
        } elseif (in_array((int) $opcion, $this->config->montosSugeridos, true)) {
            $texto = $opcion;          // eligió uno de los botones
        } else {
            return null;               // mandó un valor que no está en la lista
        }

        // Limpiamos lo que pueda haber escrito: "$ 1.500,50" -> "1500.50"
        $texto = str_replace(['$', ' '], '', trim($texto));
        if (str_contains($texto, ',')) {
            $texto = str_replace('.', '', $texto);   // saca los puntos de miles
            $texto = str_replace(',', '.', $texto);  // la coma decimal pasa a punto
        }

        if (! is_numeric($texto)) {
            return null;
        }

        return round((float) $texto, 2);   // Mercado Pago trabaja con 2 decimales
    }

    // POST /donar
    public function crear()
    {
        $this->iniciarMercadoPago();

        // 1. El monto: lo elige el usuario, pero lo controla el servidor
        $monto = $this->leerMonto();
        $min   = $this->config->minimo;
        $max   = $this->config->maximo;

        if ($monto === null) {
            return redirect()->back()->withInput()->with('error', 'Elegí o escribí un monto válido.');
        }
        if ($monto < $min || $monto > $max) {
            return redirect()->back()->withInput()->with('error',
                "El monto tiene que estar entre \${$min} y \${$max}.");
        }

        // 2. Los datos opcionales del donante
        $reglas = [
            'nombre'  => 'permit_empty|max_length[100]',
            'email'   => 'permit_empty|valid_email|max_length[150]',
            'mensaje' => 'permit_empty|max_length[200]',
        ];
        if (! $this->validate($reglas)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        // 3. Guardamos la donación ANTES de ir a Mercado Pago
        $donacionId = $this->donaciones->insert([
            'usuario_id' => session('usuario_id'),     // null si no inició sesión
            'nombre'     => trim((string) $this->request->getPost('nombre')) ?: null,
            'email'      => trim((string) $this->request->getPost('email')) ?: null,
            'mensaje'    => trim((string) $this->request->getPost('mensaje')) ?: null,
            'monto'      => $monto,
            'estado'     => 'creada',
        ]);
  // 3. Guardamos la donación ANTES de ir a Mercado Pago
  $donacionId = $this->donaciones->insert([
    'usuario_id' => session('usuario_id'),     // null si no inició sesión
    'nombre'     => trim((string) $this->request->getPost('nombre')) ?: null,
    'email'      => trim((string) $this->request->getPost('email')) ?: null,
    'mensaje'    => trim((string) $this->request->getPost('mensaje')) ?: null,
    'monto'      => $monto,
    'estado'     => 'creada',
]);

// 4. Pedimos la preferencia con el monto que eligió el usuario
try {
    $preferencia = (new PreferenceClient())->create([
        'items' => [[
            'id'          => 'donacion-' . $donacionId,
            'title'       => $this->config->titulo,
            'quantity'    => 1,
            'unit_price'  => $monto,          // <- acá entra el monto variable
            'currency_id' => 'ARS',
        ]],
        'external_reference' => (string) $donacionId,
        'back_urls' => [
            'success' => site_url('donar/exito'),
            'failure' => site_url('donar/fallo'),
            'pending' => site_url('donar/pendiente'),
        ],
        // 'auto_return' => 'approved',
    ]);
} catch (MPApiException $e) {
    log_message('error', 'MP: ' . json_encode($e->getApiResponse()->getContent()));
    $this->donaciones->update($donacionId, ['estado' => 'error']);

    return redirect()->back()->withInput()->with('error', 'No se pudo iniciar el pago. Probá de nuevo.');
}

// 5. Guardamos el id de la preferencia y mandamos al usuario a pagar
$this->donaciones->update($donacionId, ['preference_id' => $preferencia->id]);

return redirect()->to($preferencia->init_point);

        // 4. Pedimos la preferencia con el monto que eligió el usuario
        try {
            $preferencia = (new PreferenceClient())->create([
                'items' => [[
                    'id'          => 'donacion-' . $donacionId,
                    'title'       => $this->config->titulo,
                    'quantity'    => 1,
                    'unit_price'  => $monto,          // <- acá entra el monto variable
                    'currency_id' => 'ARS',
                ]],
                'external_reference' => (string) $donacionId,
                'back_urls' => [
                    'success' => site_url('donar/exito'),
                    'failure' => site_url('donar/fallo'),
                    'pending' => site_url('donar/pendiente'),
                ],
                'auto_return' => 'approved',
            ]);
        } catch (MPApiException $e) {
            log_message('error', 'MP: ' . json_encode($e->getApiResponse()->getContent()));
            $this->donaciones->update($donacionId, ['estado' => 'error']);

            return redirect()->back()->withInput()->with('error', 'No se pudo iniciar el pago. Probá de nuevo.');
        }

        // 5. Guardamos el id de la preferencia y mandamos al usuario a pagar
        $this->donaciones->update($donacionId, ['preference_id' => $preferencia->id]);

        return redirect()->to($preferencia->init_point);
    }

    // GET /donar/exito, /donar/fallo y /donar/pendiente
    public function exito()     { return $this->volver(); }
    public function fallo()     { return $this->volver(); }
    public function pendiente() { return $this->volver(); }

    private function volver()
    {
        $paymentId = $this->request->getGet('payment_id');

        if (! $paymentId || $paymentId === 'null') {
            return redirect()->to('/donar')->with('error', 'La donación no se completó.');
        }

        $donacion = $this->sincronizarPago($paymentId);
        if ($donacion === null) {
            return redirect()->to('/donar')->with('error', 'No encontramos esa donación.');
        }

        return view('donaciones/resultado', ['donacion' => $donacion]);
    }

    // Consulta el pago en Mercado Pago y actualiza la donación.
    private function sincronizarPago(string $paymentId): ?array
    {
        $this->iniciarMercadoPago();

        try {
            $pago = (new PaymentClient())->get((int) $paymentId);
        } catch (MPApiException $e) {
            log_message('error', 'MP: no se pudo leer el pago ' . $paymentId);
            return null;
        }

        $donacion = $this->donaciones->find((int) $pago->external_reference);
        if ($donacion === null) {
            return null;
        }

        $estado = $pago->status;   // approved, pending, rejected...

        // Control extra: lo que se cobró tiene que ser lo que se guardó
        if (abs((float) $pago->transaction_amount - (float) $donacion['monto']) > 0.01) {
            log_message('error', "Donación {$donacion['id']}: el monto pagado no coincide");
            $estado = 'monto_distinto';
        }

        $this->donaciones->update($donacion['id'], [
            'estado'     => $estado,
            'payment_id' => (string) $pago->id,
        ]);

        return $this->donaciones->find($donacion['id']);
    }

    // POST /donaciones/webhook
    public function webhook()
    {
        $tipo   = $this->request->getGet('type');
        $dataId = $this->request->getGet('data_id');   // llega como data.id

        if (! $this->firmaValida($dataId)) {
            return $this->response->setStatusCode(401);
        }

        if ($tipo === 'payment' && $dataId) {
            $this->sincronizarPago($dataId);
        }

        return $this->response->setStatusCode(200);
    }

    private function firmaValida(?string $dataId): bool
    {
        $firma     = $this->request->getHeaderLine('x-signature');
        $requestId = $this->request->getHeaderLine('x-request-id');

        $partes = [];
        foreach (explode(',', $firma) as $par) {
            [$clave, $valor] = array_pad(explode('=', trim($par), 2), 2, '');
            $partes[$clave] = $valor;
        }
        if (empty($partes['ts']) || empty($partes['v1'])) {
            return false;
        }

        $manifiesto = "id:{$dataId};request-id:{$requestId};ts:{$partes['ts']};";
        $esperado   = hash_hmac('sha256', $manifiesto, (string) env('MP_WEBHOOK_SECRET'));

        return hash_equals($esperado, $partes['v1']);
    }
}
