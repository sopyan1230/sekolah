// script.js 
// Login/Register form toggle
function toggleForm(formType) {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const loginTab = document.getElementById('login-tab');
    const registerTab = document.getElementById('register-tab');
    
    if (formType === 'login') {
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
        loginTab.classList.add('active');
        registerTab.classList.remove('active');
    } else {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
        loginTab.classList.remove('active');
        registerTab.classList.add('active');
    }
}

// Show success animation
function showSuccessAnimation(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success';
    successDiv.textContent = message;
    
    const container = document.querySelector('.container');
    container.insertBefore(successDiv, container.firstChild);
    
    setTimeout(() => {
        successDiv.style.opacity = '0';
        setTimeout(() => {
            successDiv.remove();
        }, 300);
    }, 3000);
}

// Show error animation
function showErrorAnimation(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-error';
    errorDiv.textContent = message;
    
    const container = document.querySelector('.container');
    container.insertBefore(errorDiv, container.firstChild);
    
    setTimeout(() => {
        errorDiv.style.opacity = '0';
        setTimeout(() => {
            errorDiv.remove();
        }, 300);
    }, 3000);
}

// Show info animation
function showInfoAnimation(message) {
    const infoDiv = document.createElement('div');
    infoDiv.className = 'alert alert-info';
    infoDiv.textContent = message;
    
    const container = document.querySelector('.container');
    container.insertBefore(infoDiv, container.firstChild);
    
    setTimeout(() => {
        infoDiv.style.opacity = '0';
        setTimeout(() => {
            infoDiv.remove();
        }, 300);
    }, 3000);
}

// Show loading animation on button
function showLoading(button) {
    const originalText = button.textContent;
    button.innerHTML = '<span class="loading"></span> Loading...';
    button.disabled = true;
    
    return function restoreButton() {
        button.textContent = originalText;
        button.disabled = false;
    };
}

// Toggle password visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁️';
    }
}

// AJAX request helper
function ajaxRequest(url, method, data, successCallback, errorCallback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    successCallback(response);
                } else {
                    errorCallback(response.message);
                }
            } catch (e) {
                errorCallback('Terjadi kesalahan dalam memproses permintaan');
            }
        } else {
            errorCallback('Terjadi kesalahan server');
        }
    };
    
    xhr.onerror = function() {
        errorCallback('Terjadi kesalahan koneksi');
    };
    
    xhr.send(data);
}

// Form validation helper
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        const formGroup = input.closest('.form-group');
        const message = formGroup.querySelector('.form-message');
        
        if (!input.value.trim()) {
            formGroup.classList.add('error');
            if (message) {
                message.textContent = 'Field ini harus diisi';
            }
            isValid = false;
        } else {
            formGroup.classList.remove('error');
        }
    });
    
    return isValid;
}

// Show success popup animation
function showSuccessPopup() {
    const successDiv = document.createElement('div');
    successDiv.className = 'success-animation';
    document.body.appendChild(successDiv);
    
    setTimeout(() => {
        successDiv.style.opacity = '0';
        setTimeout(() => {
            successDiv.remove();
        }, 300);
    }, 1500);
}