<?php

namespace App\Services;
use App\Models\UsersModel;
use InvalidArgumentException;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

final class AuthService 
{
    protected UsersModel $model;

    public function __construct()
    {
        $this->model = new UsersModel();

    }

    public function auth(string $email,string $password): bool
    {
    
        if($email == '' || $password == ''){
            throw new InvalidArgumentException("E-mail e senha não pode estar vazios!");
        }

        if (!$this->email_valido($email)){
            throw new InvalidArgumentException(("E-mail invalido!"));
        }

        
        $user = $this->model->find_by_field('email',$email);


        if (empty($user)){
            throw new InvalidArgumentException("E-mail não cadastrado!");
        }

        if(!password_verify($password,$user['senha'])){
            throw new InvalidArgumentException('Senha e/ou e-mail invalidos!');

        }

        $this->login((int)$user['id'],(string)$user["nome"]);
        return true;
    
        
    }

    private function email_valido(string $email){
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return false;
        }

        if (!checkdnsrr(substr(strrchr($email, '@'), 1), 'MX')){
            return false;
        }

        return true;
    }

    /**Efetua o login na sesssion */
    private function login(int $user_id,string $user_name): void
    {
        session_regenerate_id(true);
        $_SESSION['user_name'] = $user_name;
        $_SESSION['user_id_login'] = $user_id;
    }

    public function logout(): void 
    {
        session_destroy();
    }

    /**
     * @return int ID do insert
     */
    public function cadastrar(string $email,string $nome,string $senha): int 
    {

        if (!empty($this->model->find_by_field('email',$email))){
            throw new InvalidArgumentException('E-mail já está cadastrado a uma conta!');
        }

        return $this->model->create(['nome'=>$nome,'email'=>$email,'senha'=>password_hash($senha, PASSWORD_ARGON2ID)]);
    }

    public function start_recuperar(string $email){
        $user = $this->model->find_by_field('email',trim($email));

        if(empty($user)){
            throw new InvalidArgumentException('E-mail não cadastrado!');
        }

        if(!$this->email_valido($email)){
            throw new InvalidArgumentException('E-mail invalido!');
        }

        $code = $this->generate_code();
        $this->send_verify_email($email,$code);
        $this->store_verify_code($code,$email);
    }

    private function generate_code(){
        return substr(uniqid(rand()), 0, 5);
    }

    private function store_verify_code(string $code,string $email){
        $_SESSION['recuperar_code'] = $code;
        $_SESSION['recuperar_email'] = $email;
    }

    private function send_verify_email(string $destinatario_email,string $code){
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['EMAIL_USER'];
        $mail->Password   = $_ENV['EMAIL_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($_ENV['EMAIL_USER'], 'TaskManager');
        $mail->addAddress($destinatario_email);

        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de Senha TaskManager';
        $mail->Body    = "<h1>Seu codigo de verificação para recuperar a conta é {$code}</p>";
        $mail->AltBody = 'Caso não tenha solicitado este serviço, ignore.';

        $mail->send();
    }

    public function validar_code_recuperar(string $code){
        return $code === $_SESSION['recuperar_code'] ? True : False;
    }

    public function alterar_senha(string $email,string $novasenha){
        $user = $this->model->find_by_field('email',$email);

        if(!$user){
            throw new Exception('Usuario não existe');
        }

        $user['senha'] = password_hash($novasenha, PASSWORD_ARGON2ID);
        $u = [
            'nome'=>$user['nome'],
            'senha'=>$user['senha']
        ];

        return $this->model->update($user['id'],$u);
    }
}
