<?php
include 'header.php';
?>

<div class="contact-page" style="display: flex; align-items: center; justify-content: center; min-height: 60vh;">
    <div class="container">
        <div class="success-message" style="text-align: center; background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745; margin-bottom: 20px;"></i>
            <h2 style="color: #1A1A1A;">Mensagem Enviada com Sucesso!</h2>
            <p style="color: #666; margin: 20px 0;">Obrigado pelo seu contacto.</p>
            <p style="color: #666;">Entraremos em contacto consigo brevemente para agendar a sua consulta.</p>
            
            <div style="background: #f5f5f0; padding: 15px; border-radius: 10px; margin: 20px 0;">
                <p style="color: #666; font-size: 0.85rem;">Uma confirmação foi enviada para o seu email.</p>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="index.php" class="btn-back" style="display: inline-block; padding: 12px 30px; background: #C6A43F; color: #1A1A1A; text-decoration: none; border-radius: 5px;">Voltar à Home</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>