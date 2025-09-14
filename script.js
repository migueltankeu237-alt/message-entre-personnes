

        function togglePassword(id, el) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
                el.textContent = "🙈"; // œil barré
            } else {
                input.type = "password";
                el.textContent = "👁️"; // œil normal
            }
        }

        const mdp1 = document.getElementById('mdp1');
        const mdp2 = document.getElementById('mdp2');
        const eyes = document.querySelectorAll('.toggle-password');
        const message_error = document.querySelector('.message_error');

        // Montrer/cacher l’œil au focus/blur, empêcher la disparition au clic
        [mdp1, mdp2].forEach((input, index) => {
            input.addEventListener('focus', () => {
                eyes[index].style.display = 'inline';
            });

            input.addEventListener('blur', (e) => {
                // si le clic est sur l’œil, on ne cache pas
                if (e.relatedTarget === eyes[index]) return;
                eyes[index].style.display = 'none';
            });

            eyes[index].addEventListener('mousedown', (e) => {
                e.preventDefault(); // empêche le blur quand on clique sur l’œil
            });
        });

        // Vérification des mots de passe en direct
        mdp2.addEventListener('keyup', () => {
            if (mdp1.value !== mdp2.value) {
                message_error.innerText = "⚠️ Les mots de passe ne sont pas conformes";
            } else {
                message_error.innerText = "";
            }
            if (mdp2.value === ""){
                message_error.innerText = "";
            }
        });
           mdp1.addEventListener('keyup',()=>{
            if (mdp1.value === ""){
                message_error.innerText = "";
            }
            })