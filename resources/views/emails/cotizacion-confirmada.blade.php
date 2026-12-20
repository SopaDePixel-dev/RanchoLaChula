<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Evento confirmado</title>
</head>
<body style="margin:0;padding:0;background:#FFF8F6;font-family:Arial,Helvetica,sans-serif;color:#231917;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FFF8F6;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#FFFFFF;border:1px solid #DDC0B9;border-radius:20px;overflow:hidden;">
          <tr>
            <td style="background:linear-gradient(135deg,#2D6953 0%,#3F8A6D 100%);padding:30px 28px 24px 28px;">
              <p style="margin:0 0 6px 0;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#D7F7E8;">Rancho La Chula</p>
              <h1 style="margin:0;font-size:30px;line-height:36px;color:#FFFFFF;font-family:Georgia,'Times New Roman',serif;">¡Tu evento está confirmado!</h1>
              <p style="margin:12px 0 0 0;font-size:15px;line-height:24px;color:#ECFFF7;">Hola <strong style="color:#FFFFFF;">{{ $data['nombre'] }}</strong>, nos da mucho gusto confirmarte que tu fecha quedó reservada en Rancho La Chula.</p>
            </td>
          </tr>
          <tr>
            <td style="padding:22px 28px 8px 28px;">
              <div style="display:inline-block;background:#B1F0D4;color:#0F513C;padding:8px 14px;border-radius:999px;font-size:12px;font-weight:bold;letter-spacing:0.3px;">
                ✓ Confirmación activa
              </div>
              <p style="margin:16px 0 0 0;font-size:14px;line-height:22px;color:#56423D;">
                Tu reservación ha sido confirmada. Si necesitas hacer algún ajuste, responde a este correo o contáctanos por WhatsApp.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:14px 28px 24px 28px;">
              <h2 style="margin:0 0 12px 0;font-size:16px;color:#2D6953;font-family:Georgia,'Times New Roman',serif;">Detalles del evento</h2>
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;background:#FFF8F6;border:1px solid #F2DED9;border-radius:14px;">
                <tr><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;width:42%;">Fecha</td><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;font-weight:bold;">{{ $data['fecha'] }}</td></tr>
                <tr><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Nombre</td><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['nombre'] }}</td></tr>
                <tr><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Invitados</td><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['invitados'] }}</td></tr>
                <tr><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Tiempo extra</td><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['tiempo_extra'] ?: 'Sin tiempo extra' }}</td></tr>
                <tr><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:13px;color:#56423D;">Extras</td><td style="padding:12px 14px;border-bottom:1px solid #F2DED9;font-size:14px;color:#231917;">{{ $data['extras'] ?: 'Ninguno' }}</td></tr>
                <tr><td style="padding:12px 14px;font-size:13px;color:#56423D;">Notas</td><td style="padding:12px 14px;font-size:14px;color:#231917;">{{ $data['notas'] ?: 'Sin notas' }}</td></tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding:0 28px 28px 28px;">
              <p style="margin:0;font-size:13px;line-height:20px;color:#8A726C;">Rancho La Chula · Te esperamos para celebrar tu evento.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>