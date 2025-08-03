document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formLogin");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const passwordError = document.getElementById("passwordError");

  // Expresión regular para validar contraseña segura
  const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

  // Validación en tiempo real
  emailInput.addEventListener("input", () => {
    if (emailInput.validity.valid) {
      emailInput.classList.remove("is-invalid");
      emailInput.classList.add("is-valid");
    } else {
      emailInput.classList.remove("is-valid");
      emailInput.classList.add("is-invalid");
    }
  });

  passwordInput.addEventListener("input", () => {
    if (passwordRegex.test(passwordInput.value)) {
      passwordInput.classList.remove("is-invalid");
      passwordInput.classList.add("is-valid");
    } else {
      passwordInput.classList.remove("is-valid");
      passwordInput.classList.add("is-invalid");
    }
  });

  // Validación al enviar el formulario
  form.addEventListener("submit", function (event) {
    let valid = true;

    if (!emailInput.validity.valid) {
      emailInput.classList.add("is-invalid");
      valid = false;
    }

    if (!passwordRegex.test(passwordInput.value)) {
      passwordInput.classList.add("is-invalid");
      passwordError.textContent = "Contraseña insegura. Usa mínimo 8 caracteres, 1 mayúscula, 1 número y 1 símbolo.";
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
      event.stopPropagation();
    }
  });
});
