<?php
/**
 * CONSULTA DE ESTATUS CFDI (SAT) - PROFAC 4.0
 * Puerto: 1443
 * Método: ConsultaEstatusSatExterno
 */
$wsdlUrl = "https://timbracfdi33.mx:1443/Timbrado.asmx?wsdl";
// 1. Configuración de parámetros
$params = array(
'usuarioIntegrador' => '',
'folioUUID' => strtoupper(''),
'rfcEmisor' => '',
'rfcReceptor' => '', // Sustituir por el RFC del receptor
'total' => 1150 // El total de la factura con decimales (ej: 116.00)
);

// 2. Creación del contexto de seguridad y cliente SOAP
try {
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $client = new SoapClient($wsdlUrl, [
        'stream_context' => $context,
        'cache_wsdl'     => WSDL_CACHE_NONE,
        'trace'          => true,
        'exceptions'     => true
    ]);

    // // 3. Ejecución de la consulta
    // $params = [
    //     'usuarioIntegrador' => $usuarioIntegrador,
    //     'folioUUID'         => $folioUUID,
    //     'rfcEmisor'         => $rfcEmisor,
    //     'rfcReceptor'       => $rfcReceptor,
    //     'total'             => $totalFactura
    // ];

    $response = $client->ConsultaEstatusSatExterno($params);

    // 4. Procesamiento de la respuesta "anyType"
    if (isset($response->ConsultaEstatusSatExternoResult->anyType)) {
        $resArray = $response->ConsultaEstatusSatExternoResult->anyType;

        // El Índice [3] contiene la cadena concatenada del SAT
        $dataRaw = isset($resArray[3]) ? $resArray[3] : '';

        $resultadoFinal = interpretarRespuestaSat($dataRaw);
    }

} catch (SoapFault $e) {
    $errorMsg = "Error de conexión: " . $e->getMessage();
}
//print_r($resultadoFinal);
/**
 * Función para limpiar la respuesta concatenada de Profact
 */
function interpretarRespuestaSat($cadena) {


    $data = [
        'Estado'        => 'No Encontrado',
        'Cancelable'    => 'Desconocido',
        'Mensaje'       => 'Error en los datos enviados o UUID inexistente',
        'EsVigente'     => false
    ];

    if (empty($cadena)) return $data;

    // Detectar Estado
    if (stripos($cadena, 'Vigente') !== false) {
        $data['Estado'] = 'VIGENTE';
        $data['EsVigente'] = true;
    } elseif (stripos($cadena, 'Cancelado') !== false) {
        $data['Estado'] = 'CANCELADO';
    }

    // Detectar Cancelabilidad
    if (stripos($cadena, 'NoCancelable') !== false) {
        $data['Cancelable'] = 'No es posible cancelar (Tiene relaciones)';
    } elseif (stripos($cadena, 'CancelableSinAceptacion') !== false) {
        $data['Cancelable'] = 'Cancelable sin aviso al cliente';
    } elseif (stripos($cadena, 'CancelableConAceptacion') !== false) {
        $data['Cancelable'] = 'Requiere autorización del cliente';
    }

    // Detectar Mensaje de éxito
    if (stripos($cadena, 'S - Comprobante obtenido satisfactoriamente') !== false) {
        $data['Mensaje'] = 'El SAT confirmó la existencia del folio.';
    }

    return $data;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Validador de Facturas</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 450px; }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .row { margin-bottom: 15px; }
        .label { font-size: 12px; color: #7f8c8d; text-transform: uppercase; font-weight: bold; }
        .value { font-size: 16px; color: #2c3e50; margin-top: 4px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        .badge-vigente { background: #d4edda; color: #155724; }
        .badge-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="box">
    <h2>Estatus SAT</h2>

    <?php if (isset($errorMsg)): ?>
        <div class="badge badge-error"><?php echo $errorMsg; ?></div>
    <?php else: ?>
        <div class="row">
            <div class="label">Folio Fiscal</div>
            <div class="value" style="font-size: 13px;"><?php echo $params['folioUUID']; ?></div>
        </div>

        <div class="row">
            <div class="label">Estado en el SAT</div>
            <div class="value">
                <span class="badge <?php echo $resultadoFinal['EsVigente'] ? 'badge-vigente' : 'badge-error'; ?>">
                    <?php echo $resultadoFinal['Estado']; ?>
                </span>
            </div>
        </div>

        <div class="row">
            <div class="label">Cancelabilidad</div>
            <div class="value"><?php echo $resultadoFinal['Cancelable']; ?></div>
        </div>

        <div class="row">
            <div class="label">Resultado PAC</div>
            <div class="value" style="font-size: 14px; italic;"><?php echo $resultadoFinal['Mensaje']; ?></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>