// Menu mobile
function initMobileMenu() {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    
    if (!sidebar) return;
    
    function checkMobile() {
        if (window.innerWidth <= 768) {
            if (menuToggle) menuToggle.style.display = 'block';
            sidebar.style.position = 'fixed';
            sidebar.style.transform = 'translateX(-100%)';
        } else {
            if (menuToggle) menuToggle.style.display = 'none';
            sidebar.style.transform = 'translateX(0)';
            sidebar.style.position = 'fixed';
        }
    }
    
    checkMobile();
    window.addEventListener('resize', checkMobile);
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            if (sidebar.style.transform === 'translateX(-100%)') {
                sidebar.style.transform = 'translateX(0)';
                sidebar.classList.add('active');
            } else {
                sidebar.style.transform = 'translateX(-100%)';
                sidebar.classList.remove('active');
            }
        });
    }
}

// Relógio
function updateClock() {
    const clock = document.getElementById('clock');
    if (clock) {
        const now = new Date();
        clock.textContent = now.toLocaleDateString('pt-PT') + ' ' + now.toLocaleTimeString('pt-PT');
    }
}

// Busca em tempo real
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
}

// Confirmação de exclusão
function initDeleteConfirm() {
    const deleteBtns = document.querySelectorAll('.btn-danger');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('⚠️ Tem certeza que deseja excluir?\n\nEsta ação não pode ser desfeita!')) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    initMobileMenu();
    initSearch();
    initDeleteConfirm();
    updateClock();
    setInterval(updateClock, 1000);
});