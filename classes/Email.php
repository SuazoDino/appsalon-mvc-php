<?php
namespace Classes;
use PHPMailer\PHPMailer\PHPMailer;



class Email
{
    public $email;
    public $nombre;
    public $token;
    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }
    public function enviarConfirmacion()
    {
        // Crear el objeto de email
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->SMTPSecure = 'tls';

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress($this->email, $this->nombre);
        $mail->Subject = 'Confirma tu cuenta';
        // SetHTML
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = "<html>";
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has creado tu cuenta en App Salon, solo debes confirmar presionando el siguiente enlace</p>";
        $contenido .= "<p>Presiona aqui: <a href=" . $_ENV['APP_URL'] . "/confirmar?token=" . $this->token . ">Confirmar cuenta</a> </p>";

        $contenido .= "<p>Si no creaste esta cuenta, puedes ignorar este mensaje.</p>";
        $contenido .= "</html>";
        $mail->Body = $contenido;

        //Enviar mail
        $resultado = $mail->send();
        if (!$resultado) {
            error_log('Mailer Error: ' . $mail->ErrorInfo);
        }
    }
    public function enviarInstrucciones()
    {
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->SMTPSecure = 'tls';

        $mail->setFrom('cuentas@appsalon.com');
        $mail->addAddress($this->email, $this->nombre);
        $mail->Subject = 'Restablece tu password';
        // SetHTML
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $contenido = "<html>";
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has solicitado restablecer tu password, sigue el siguiente enlace para poder hacerlo</p>";
        $contenido .= "<p>Presiona aqui: <a href=" . $_ENV['APP_URL'] . "/recuperar?token=" . $this->token . ">Restablecer Password</a> </p>";

        $contenido .= "<p>Si no creaste esta cuenta, puedes ignorar este mensaje.</p>";
        $contenido .= "</html>";
        $mail->Body = $contenido;

        // Enviar el email
        $mail->send();
    }
}



?>