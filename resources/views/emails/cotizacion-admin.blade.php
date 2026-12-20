<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nueva cotización</title>
</head>
<body style="margin:0;padding:0;background:#FFF8F6;font-family:Arial,Helvetica,sans-serif;color:#231917;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FFF8F6;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#FFFFFF;border:1px solid #DDC0B9;border-radius:20px;overflow:hidden;">
          <tr>
            <td style="background:#882D15;padding:28px 28px 22px 28px;">
              <p style="margin:0 0 6px 0;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#FFD9CF;">Rancho La Chula</p>
              <h1 style="margin:0;font-size:28px;line-height:34px;color:#FFFFFF;font-family:Georgia,'Times New Roman',serif;">Nueva solicitud de cotización</h1>
              <p style="margin:10px 0 0 0;font-size:14px;line-height:22px;color:#FFD9CF;">Se recibió una nueva solicitud desde la página web.</p>
            </td>
          </tr>
          <tr>
            <td style="padding:24px 28px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;width:40%;">Fecha solicitada</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;font-weight:bold;">{{ $data['fecha'] }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Disponibilidad</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['disponibilidad'] ?? 'N/D' }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Nombre</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['nombre'] }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Correo</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['correo'] }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Teléfono</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['telefono'] }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Invitados</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['invitados'] }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Tiempo extra</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['tiempo_extra'] ?: 'Sin tiempo extra' }}</td></tr>
                <tr><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Extras</td><td style="padding:10px 0;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['extras'] ?: 'Ninguno' }}</td></tr>
                <tr><td style="padding:10px 0;font-size:13px;color:#56423D;vertical-align:top;">Notas</td><td style="padding:10px 0;font-size:14px;color:#231917;">{{ $data['notas'] ?: 'Sin notas' }}</td></tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:0 28px 28px 28px;">
              <div style="background:#FFF1ED;border:1px solid #FADCD5;border-radius:12px;padding:14px 16px;font-size:13px;line-height:20px;color:#56423D;">
                <strong style="color:#882D15;">Siguiente paso:</strong> contactar al cliente para confirmar disponibilidad y cotización.
              </div>
            </td>
          </tr>
          <tr>
            <td style="background:#FFF1ED;padding:16px 28px;font-size:12px;line-height:18px;color:#8A726C;text-align:center;">
              Rancho La Chula · Salón campestre para eventos
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>