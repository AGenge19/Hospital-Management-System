
    


]

function validateLoginForm() {
    let errors = [];

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const role= document.getElementById('role').value

    if (username === '') {
        errors.push('Username is required');
    }
    if (password.lengh === '') {
        errors.push('Password must be at least 6 characters');
    }
    if (role === '') {
        errors.push('Select a role');
    }
    if (errors.length > 0) {
        document.getElementById('erro-box').innerHTML = errors.joing('<br>');
        return false
    }

    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');

        if(loginForm) {
            loginForm.addEventListener('submit', function(event) {
                if (!validateLoginForm()) {
                    event.preventDefault();
                }
            })
        }
    })
}