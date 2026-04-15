// Плавная прокрутка для якорей
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Подтверждение удаления
document.querySelectorAll('.btn-danger').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if (!confirm('Вы уверены?')) {
            e.preventDefault();
        }
    });
});

// Активная вкладка в личном кабинете
const tabs = document.querySelectorAll('.profile-sidebar a');
const sections = document.querySelectorAll('.profile-content section');

tabs.forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        
        tabs.forEach(t => t.classList.remove('active-tab'));
        this.classList.add('active-tab');
        
        const targetId = this.getAttribute('href').substring(1);
        sections.forEach(section => {
            section.style.display = section.id === targetId ? 'block' : 'none';
        });
    });
});

// Показываем первую секцию при загрузке
if (sections.length > 0) {
    sections.forEach((section, index) => {
        section.style.display = index === 0 ? 'block' : 'none';
    });
}