document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[type="text"]');
            const selects = form.querySelectorAll('select[required]');
            let isValid = true;
            
            inputs.forEach(function(input) {
                if (input.value.trim() === '') {
                    isValid = false;
                    input.style.borderColor = '#e74c3c';
                    
                    setTimeout(function() {
                        input.style.borderColor = '#ddd';
                    }, 2000);
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            selects.forEach(function(select) {
                if (select.value === '' || select.value === null) {
                    isValid = false;
                    select.style.borderColor = '#e74c3c';
                    
                    setTimeout(function() {
                        select.style.borderColor = '#ddd';
                    }, 2000);
                } else {
                    select.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Por favor, complete todos los campos requeridos.');
            }
        });
    });
    
    const deleteLinks = document.querySelectorAll('a[href*="borrar"]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('¿Está seguro de que desea eliminar este registro?')) {
                e.preventDefault();
            }
        });
    });
    
    const inputs = document.querySelectorAll('input[type="text"]');
    inputs.forEach(function(input) {
        input.addEventListener('focus', function() {
            this.style.borderColor = '#3498db';
        });
        
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                this.style.borderColor = '#27ae60';
            } else {
                this.style.borderColor = '#ddd';
            }
        });
    });
    
    const selects = document.querySelectorAll('select');
    selects.forEach(function(select) {
        select.addEventListener('focus', function() {
            this.style.borderColor = '#3498db';
        });
        
        select.addEventListener('change', function() {
            if (this.value !== '' && this.value !== null) {
                this.style.borderColor = '#27ae60';
            } else {
                this.style.borderColor = '#ddd';
            }
        });
        
        select.addEventListener('blur', function() {
            if (this.value !== '' && this.value !== null) {
                this.style.borderColor = '#27ae60';
            } else {
                this.style.borderColor = '#ddd';
            }
        });
    });
});

