// script.js - Custom JavaScript untuk Website Tape Balap Mas Boyyy

// Konfigurasi Social Media
const socialMediaConfig = {
    instagram: {
        url: "https://instagram.com/tape_balapmasboyyy",
        username: "@tape_balapmasboyyy"
    },
    tiktok: {
        url: "https://tiktok.com/@tape_balapmasboyyyy",
        username: "@tape_balapmasboyyyy"
    },
    facebook: {
        url: "https://facebook.com/tapebalapmasboyyy",
        username: "Tape Balap Mas Boy"
    },
    whatsapp: {
        url: "https://wa.me/6282331234600",
        phone: "+62 823-3123-4600"
    }
};

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Website Tape Balap Mas Boyyy siap!');
    
    // Update tahun copyright
    const yearSpan = document.getElementById('current-year');
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }
    
    // Fungsi untuk membuka social media
    window.openSocialMedia = function(platform) {
        if (socialMediaConfig[platform]) {
            window.open(socialMediaConfig[platform].url, '_blank');
        }
    };
    
    // WhatsApp order function
    window.orderViaWhatsApp = function() {
        const message = encodeURIComponent("Halo Tape Balap Mas Boyyy, saya mau pesan tape");
        window.open(`https://wa.me/6282331234600?text=${message}`, '_blank');
    };
    
    // Back to top button
    const backToTopBtn = document.createElement('button');
    backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopBtn.className = 'btn btn-primary back-to-top';
    backToTopBtn.style.cssText = `
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: none;
        z-index: 1000;
        background-color: #ff6b35;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    `;
    
    backToTopBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
        this.style.boxShadow = '0 6px 16px rgba(0,0,0,0.2)';
    });
    
    backToTopBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    });
    
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    document.body.appendChild(backToTopBtn);
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'flex';
            backToTopBtn.style.alignItems = 'center';
            backToTopBtn.style.justifyContent = 'center';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    // Product card animation
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 15px 30px rgba(255, 107, 53, 0.2)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
        });
    });
    
    // Social media share function
    window.shareToSocialMedia = function(platform) {
        const currentUrl = encodeURIComponent(window.location.href);
        const title = encodeURIComponent('Tape Balap Mas Boyyy - Camilan Tradisional Citarasa Sensasional');
        
        let shareUrl = '';
        
        switch(platform) {
            case 'facebook':
                shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
                break;
            case 'twitter':
                shareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=${title}`;
                break;
            case 'whatsapp':
                shareUrl = `https://wa.me/?text=${title}%20${currentUrl}`;
                break;
        }
        
        if (shareUrl) {
            window.open(shareUrl, '_blank', 'width=600,height=400');
        }
    };
    
    // Animasi saat halaman di-scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);
    
    // Terapkan animasi ke elemen yang ingin diamati
    const animatedElements = document.querySelectorAll('.product-card, .feature-icon');
    animatedElements.forEach(el => {
        observer.observe(el);
    });
});