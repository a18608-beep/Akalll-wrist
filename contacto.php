<?php
// ============================================
// PÁGINA DE CONTACTO E MARCAÇÃO DE CONSULTA
// ============================================

$relogio_selecionado = isset($_GET['watch']) ? $_GET['watch'] : '';

include 'header.php';
?>

<section class="contact-page">
    <div class="container">
        <h2 class="section-title">Marque uma Consulta</h2>
        <div class="divider"></div>
        <p class="section-subtitle">Entre em contacto connosco para uma experiência personalizada</p>

        <div class="contact-grid">
            <!-- Informações de Contacto -->
            <div class="contact-info">
                <h2>Informações de Contacto</h2>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-text">
                        <h3>Morada</h3>
                        <p>Avenida da Liberdade, 245<br>1250-143 Lisboa, Portugal</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-text">
                        <h3>Telefone</h3>
                        <p>+351 210 000 000</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <h3>Email</h3>
                        <p>a18608@aejactavira.pt</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-text">
                        <h3>Horário</h3>
                        <p>Segunda a Sexta: 10h - 19h<br>Sábado: 10h - 16h</p>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Formulário de Contacto - Envia para a18608@aejactavira.pt -->
            <div class="contact-form">
                <h2>Marque a sua Consulta</h2>
                
                <!-- FORMULÁRIO QUE ENVIA PARA O EMAIL -->
                    <form action="enviar_contacto.php" method="POST" id="contactForm">                    <!-- Configurações do FormSubmit -->
                    
                    
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone">Telefone *</label>
                        <input type="tel" id="telefone" name="telefone" pattern="[0-9]{9}" maxlength="9" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="relogio">Relógio de Interesse</label>
                        <input type="text" id="relogio" name="relogio" value="<?php echo htmlspecialchars($relogio_selecionado); ?>" placeholder="Ex: Rolex Daytona">
                    </div>
                    
                    <div class="form-group">
                        <label for="data">Data Preferida para Consulta *</label>
                        <input type="date" id="data" name="data_preferida" required>
                        <small style="color: #666; font-size: 0.7rem;">⚠️ Não é possível marcar datas passadas. Apenas datas futuras.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="mensagem">Mensagem</label>
                        <textarea id="mensagem" name="mensagem" placeholder="Deixe a sua mensagem..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Enviar Mensagem <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>

        <!-- Mapa -->
        <div class="mapa">
            <h2>Onde Estamos</h2>
            <div class="mapa-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3113.789764310778!2d-9.14813198466532!3d38.72431097960387!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd1933a3b6a7d4b%3A0x5a6e2b6c2b6e2b6e!2sAv.%20da%20Liberdade%2C%20Lisboa!5e0!3m2!1spt!2spt!4v1700000000000!5m2!1spt!2spt" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<script>
// Validação do formulário com verificação de data
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    const nome = document.getElementById('nome').value;
    const email = document.getElementById('email').value;
    const telefone = document.getElementById('telefone').value;
    const data = document.getElementById('data').value;
    
    // Validação de campos obrigatórios
    if (!nome || !email || !telefone) {
        e.preventDefault();
        alert('Por favor, preencha todos os campos obrigatórios (*)');
        return;
    }
    
    // Validação de data - não permitir datas passadas
    if (data) {
        const selectedDate = new Date(data);
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Reset time to compare only dates
        
        if (selectedDate < today) {
            e.preventDefault();
            alert('❌ Não é possível marcar consulta para uma data passada!\nPor favor, selecione uma data futura.');
            return;
        }
        
        // Validação para datas muito distantes (máximo 1 ano)
        const oneYearLater = new Date();
        oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
        
        if (selectedDate > oneYearLater) {
            e.preventDefault();
            alert('⚠️ Só é possível marcar consultas até 1 ano de antecedência.\nPor favor, selecione uma data mais próxima.');
            return;
        }
    }
    
    // Validação de telefone (deve ter 9 dígitos)
    if (telefone && telefone.length !== 9) {
        e.preventDefault();
        alert('⚠️ O número de telefone deve ter 9 dígitos!');
        return;
    }
});

// Set minimum date in calendar to today (no past dates)
document.addEventListener('DOMContentLoaded', function() {
    const dataInput = document.getElementById('data');
    if (dataInput) {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        const minDate = `${year}-${month}-${day}`;
        dataInput.setAttribute('min', minDate);
        
        // Set max date to 1 year from now
        const maxDateYear = today.getFullYear() + 1;
        const maxDate = `${maxDateYear}-${month}-${day}`;
        dataInput.setAttribute('max', maxDate);
    }
});
</script>

<style>
/* Additional styles for disabled past dates */
input[type="date"] {
    cursor: pointer;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    filter: invert(0.5);
}

input[type="date"]:disabled {
    background: #f0f0f0;
    cursor: not-allowed;
}
</style>

<?php include 'footer.php'; ?>