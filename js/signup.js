document.addEventListener('DOMContentLoaded', () => {
	const form = document.getElementById('signupForm');

	form.addEventListener('submit', function(event) {
		event.preventDefault();

		const isFormValid = validateForm();

		if (isFormValid) {
			console.log('Form valid, sending data.');
			salvarUsuario();
			// window.location.href = "index.html";
		} else {
			console.log('Form invalid, please check the fields.');
		}
	});
});

function validateFullName() {
	const fullName = document.getElementById('fullName').value.trim();
	if (fullName.length < 2) {
		document.getElementById('nameError').textContent = 'Full name must be at least 2 characters long.';
		return false;
	}
	return true;
}

function validateEmail() {
	const email = document.getElementById('email').value.trim();
	const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	if (!emailRegex.test(email)) {
		document.getElementById('emailError').textContent = 'Please enter a valid email address.';
		return false;
	}
	return true;
}

function validatePsswd() {
	const password = document.getElementById('password').value.trim();
	const passwordRepeat = document.getElementById('password_repeat').value.trim();

	if (password.length < 12) {
		document.getElementById('passwordError').textContent = 'Password must be at least 12 characters long.';
		return false;
	}
	if (password !== passwordRepeat) {
		document.getElementById('passwordError2').textContent = 'Passwords must match.';
		return false;
	}
	return true;
}

function validateForm() {
	document.querySelectorAll('.error').forEach(e => e.textContent = '');
	const isValidName = validateFullName();
	const isValidEmail = validateEmail();
	const isValidPsswd = validatePsswd();

	return isValidName && isValidEmail && isValidPsswd;
}

async function salvarUsuario() {
    const fullName = document.getElementById('fullName').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();

    try {
        // ✅ Caminho correto para o arquivo signup.php
        const response = await fetch('database/api/signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                fullName,
                email,
                password
            })
        });

        // ✅ Verificar se a resposta é JSON válido
        const contentType = response.headers.get("content-type");
        if (!contentType || !contentType.includes("application/json")) {
            throw new Error("Resposta não é JSON válido");
        }

        const resultado = await response.json();
        console.log(resultado);

        if (resultado.success) {
            alert("Usuário cadastrado com sucesso!");
            window.location.href = "signin.html";
        } else {
            alert("Erro ao cadastrar: " + (resultado.message || "Verifique os dados."));
        }

    } catch (error) {
        console.error("Erro ao salvar usuário:", error);
        alert("Ocorreu um erro ao conectar com o servidor.");
    }
}
