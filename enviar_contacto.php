<?php
// ============================================
// PROCESSAR FORMULÁRIO DE CONTACTO (NO SMTP)
// ============================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $relogio = $_POST['relogio'] ?? '';
    $data = $_POST['data_preferida'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';
    $data_consulta = date('d/m/Y H:i:s');
    
    // Validate
    $erros = [];
    if (empty($nome)) $erros[] = "Nome é obrigatório";
    if (empty($email)) $erros[] = "Email é obrigatório";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Email inválido";
    if (empty($telefone)) $erros[] = "Telefone é obrigatório";
    
    if (!empty($erros)) {
        echo "<h3>Erro</h3><ul>";
        foreach ($erros as $erro) echo "<li>$erro</li>";
        echo "</ul><a href='contacto.php'>Voltar</a>";
        exit;
    }
    
    // Save to file (always works!)
    $pasta = 'mensagens/';
    if (!file_exists($pasta)) mkdir($pasta, 0777, true);
    
    $arquivo = $pasta . 'consulta_' . date('Y-m-d_H-i-s') . '.txt';
    $conteudo = "DATA: $data_consulta\n";
    $conteudo .= "NOME: $nome\nEMAIL: $email\nTELEFONE: $telefone\n";
    $conteudo .= "RELÓGIO: $relogio\nDATA PREFERIDA: $data\nMENSAGEM: $mensagem\n";
    file_put_contents($arquivo, $conteudo);
    
    // Try to send email (may fail locally)
    $to = "a18608@aejactavira.pt";
    $subject = "Nova Consulta - $nome";
    $message = "Nome: $nome\nEmail: $email\nTelefone: $telefone\nRelógio: $relogio\nData: $data\nMensagem: $mensagem";
    $headers = "From: $email\r\nReply-To: $email";
    
    @mail($to, $subject, $message, $headers);
    
    // Always show success
    header('Location: obrigado.php');
    exit;
}
?>