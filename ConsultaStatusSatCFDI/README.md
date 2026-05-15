\# 🧾 Consulta de Estatus CFDI (SAT) - Profact 4.0



Este script en \*\*PHP\*\* permite consultar el estatus de un CFDI directamente contra el servicio de Profact (Puerto 1443, método `ConsultaEstatusSatExterno`).  

La consulta devuelve información sobre la vigencia del comprobante, su cancelabilidad y mensajes de validación del SAT.



\---



\## 🚀 Funcionalidades principales

\- Conexión vía \*\*SOAP\*\* al servicio de Profact (`Timbrado.asmx?wsdl`).  

\- Consulta del estatus de un CFDI usando parámetros básicos:

&#x20; - `usuarioIntegrador`

&#x20; - `folioUUID` (UUID del CFDI)

&#x20; - `rfcEmisor`

&#x20; - `rfcReceptor`

&#x20; - `total` (importe del CFDI con decimales).  

\- Procesamiento de la respuesta del SAT (cadena concatenada `anyType`).  

\- Interpretación de resultados:

&#x20; - Estado: \*\*VIGENTE\*\* o \*\*CANCELADO\*\*.  

&#x20; - Cancelabilidad: sin aceptación, con aceptación o no cancelable.  

&#x20; - Mensaje de confirmación del SAT.  

\- Interfaz web sencilla para mostrar resultados con estilos y badges visuales.



\---



\## 📂 Estructura del script

\- \*\*Configuración de parámetros\*\*: Se definen los datos del CFDI a consultar.  

\- \*\*Cliente SOAP\*\*: Se crea el contexto de seguridad y se inicializa el cliente.  

\- \*\*Consulta\*\*: Se ejecuta el método `ConsultaEstatusSatExterno`.  

\- \*\*Interpretación\*\*: Se procesa la respuesta y se determina el estado.  

\- \*\*Interfaz HTML/CSS\*\*: Se muestran los resultados en una caja con diseño limpio.



\---



\## ▶️ Uso

1\. Configura los parámetros en el script:

&#x20;  ```php

&#x20;  $params = array(

&#x20;      'usuarioIntegrador' => 'TU\_USUARIO',

&#x20;      'folioUUID' => strtoupper('UUID\_DEL\_CFDI'),

&#x20;      'rfcEmisor' => 'RFC\_EMISOR',

&#x20;      'rfcReceptor' => 'RFC\_RECEPTOR',

&#x20;      'total' => 1150.00

&#x20;  );



