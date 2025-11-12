<?php
class Conexao {
    private string $host = "localhost";
    private string $usuario = "root";
    private string $senha = "";
    private string $banco = "webknot";

    public function getConexao(): mysqli {
        $conn = new mysqli($this->host, $this->usuario, $this->senha, $this->banco);

        if ($conn->connect_error) {
            die("Erro de conexão: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
?>
