<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * WompiService — Integración con la pasarela de pagos Wompi El Salvador.
 */
class WompiService
{
    private string $clientId;
    private string $clientSecret;
    private string $tokenUrl;
    private string $apiUrl;
    private string $audience;

    public function __construct()
    {
        $this->clientId     = config('services.wompi.client_id');
        $this->clientSecret = config('services.wompi.client_secret');
        $this->tokenUrl     = config('services.wompi.token_url');
        $this->apiUrl       = config('services.wompi.api_url');
        $this->audience     = config('services.wompi.audience');
    }

    /**
     * Obtiene un access token de Wompi.
     */
    public function getAccessToken(): ?string
    {
        try {
            $response = Http::asForm()->post($this->tokenUrl, [
                'grant_type'    => 'client_credentials',
                'client_id'     => $this->clientId,
                'client_secret' => $this->clientSecret,
                'audience'      => $this->audience,
            ]);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error('[WompiService] Error al obtener token', [
                'status' => $response->status(),
                'body'   => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('[WompiService] Excepción al obtener token: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Genera un enlace de pago (EnlacePago).
     *
     * @param float  $amount      Monto de la transacción.
     * @param string $redirectUrl URL a la que regresará el usuario tras pagar.
     * @return string|null URL del enlace de pago generado.
     */
    public function createPaymentLink(float $amount, string $redirectUrl): ?string
    {
        $token = $this->getAccessToken();
        if (!$token) return null;

        try {
            $identificador = (string) Str::uuid();

            $response = Http::withToken($token)
                ->withHeaders(['Content-Type' => 'application/json-patch+json'])
                ->post("{$this->apiUrl}/EnlacePago", [
                    'idAplicativo' => '',
                    'identificadorEnlaceComercio' => $identificador,
                    'monto' => $amount,
                    'nombreProducto' => config('app.name', 'Match Store'),
                    'formaPago' => [
                        'permitirTarjetaCreditoDebido' => true,
                        'permitirPagoConPuntoAgricola' => false,
                        'permitirPagoEnCuotasAgricola' => true,
                        'permitirPagoEnBitcoin'        => false,
                    ],
                    'cantidadMaximaCuotas' => '12',
                    'infoProducto' => [
                        'descripcionProducto' => 'Compra en ' . config('app.name'),
                        'urlImagenProducto' => 'https://i.imgur.com/m60HKKt.png', // URL pública requerida
                    ],

                    'configuracion' => [
                        'urlRedirect' => $redirectUrl,
                        'esMontoEditable' => false,
                        'esCantidadEditable' => false,
                        'cantidadPorDefecto' => 1,
                        'duracionInterfazIntentoMinutos' => 15,
                        'urlRetorno' => $redirectUrl,
                        'emailsNotificacion' => 'g.alexis7112@gmail.com', // Requerido por Wompi
                        'notificarTransaccionCliente' => true,
                    ],

                    'vigencia' => [
                        'fechaInicio' => now()->toISOString(),
                        'fechaFin'    => now()->addMonths(3)->toISOString(),
                    ],
                    'limitesDeUso' => [
                        'cantidadMaximaPagosExitosos' => 1,
                        'cantidadMaximaPagosFallidos' => 3
                    ]
                ]);

            if ($response->successful()) {
                return $response->json('urlEnlace');
            }

            Log::error('[WompiService] Error al crear enlace de pago', [
                'status' => $response->status(),
                'body'   => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('[WompiService] Excepción al crear enlace de pago: ' . $e->getMessage());
        }

        return null;
    }
}
