<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/classes/Conexao.php';

try {
    if (!isset($_GET['l'])) {
        die("Link inválido");
    }

    $codigo = $_GET['l'];

    $db = new Conexao();
    $conn = $db->getConexao();

    $stmt = $conn->prepare("SELECT url_original, total_cliques FROM Link WHERE url_curta = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($row = $resultado->fetch_assoc()) {
        // incrementa cliques
        $novoTotal = $row['total_cliques'] + 1;
        $stmtUpdate = $conn->prepare("UPDATE Link SET total_cliques = ? WHERE url_curta = ?");
        $stmtUpdate->bind_param("is", $novoTotal, $codigo);
        $stmtUpdate->execute();

        // redireciona pra URL original
        header("Location: " . $row['url_original']);
        exit;
    } else {
        echo "Link não encontrado ou expirado.";
    }

} catch (Exception $e) {
    echo "Erro no servidor: " . $e->getMessage();
}
?>
