document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('signinForm');
    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const isFormValid = validateForm();
        if (isFormValid) {
            await fazerLogin();
        }
    });
});

async function fazerLogin() {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();

    try {
        const response = await fetch('database/api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const resultado = await response.json();

        if (resultado.success) {
            alert('Login realizado com sucesso!');
            window.location.href = 'dashboard.html';
        } else {
            alert('Erro: ' + resultado.message);
        }
    } catch (error) {
        console.error('Erro ao fazer login:', error);
        alert('Erro ao conectar com o servidor');
    }
}

function validateEmail(){
	const email = document.getElementById('email').value.trim();

	// regex for email validation (eu totalmente fiz isso de cabeça)
	const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	if (!emailRegex.test(email)) {
		document.getElementById('emailError').textContent = 'Please enter a valid email address.';
		return false;
	}
	return true;
}

function validatePsswd(){
	const password = document.getElementById('password').value.trim();

	// VALIDAÇÃO DA SENHA NO LOGIN (PRECISA DE BANCO DE DADOS)
	if (password.length === 0) {
    	document.getElementById('passwordError').textContent = 'Por favor, insira sua senha.';
    return false;
	}

	return true;
}

function validateForm() {
	document.querySelectorAll('.error').forEach(e => e.textContent = '');
	const isValidEmail = validateEmail();
	const isValidPsswd = validatePsswd();

	return isValidEmail && isValidPsswd;
}