document.addEventListener('DOMContentLoaded', () => {
    const backToTopBtn = document.getElementById('backToTop');
    const circle = document.querySelector('.progress-ring__circle');
    
    // Hitung keliling lingkaran (2 * π * r) -> r = 20
    const radius = circle.r.baseVal.value;
    const circumference = 2 * Math.PI * radius;

    // Pengaturan awal SVG Dash
    circle.style.strokeDasharray = `${circumference} ${circumference}`;
    circle.style.strokeDashoffset = circumference;

    function updateProgress() {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        
        // Hitung persentase scroll (0.0 sampai 1.0)
        const scrollFraction = scrollHeight > 0 ? scrollTop / scrollHeight : 0;
        
        // Hitung offset garis melingkar
        const offset = circumference - (scrollFraction * circumference);
        circle.style.strokeDashoffset = offset;

        // Tampilkan/sembunyikan tombol (muncul setelah scroll > 100px)
        if (scrollTop > 100) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    }

    // Event listener saat halaman di-scroll
    window.addEventListener('scroll', updateProgress);

    // Smooth scroll ke atas saat tombol diklik
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});