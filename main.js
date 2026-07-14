const menuToggle = document.getElementById('mobile-menu');
const overlay = document.getElementById('nav-overlay');
const closeBtn = document.querySelector('.close-btn');

// เปิดเมนู
menuToggle.addEventListener('click', () => {
    overlay.style.width = '100%';
});

// ปิดเมนู
closeBtn.addEventListener('click', () => {
    overlay.style.width = '0%';

    
});

function toggleDropdown() {
    const dropdown = document.getElementById("myDropdown");
    const arrow = document.querySelector(".arrow");
    
    // สลับคลาส show เพื่อเปิด/ปิด
    dropdown.classList.toggle("show");
    
    // หมุนลูกศร (ถ้าต้องการ)
    arrow.classList.toggle("rotate-arrow");
}


        // 2. ฟังก์ชันควบคุมการกาง Dropdown (รองรับไม่จำกัดเมนู)
        const dropButtons = document.querySelectorAll('.dropbtn');

        dropButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // หยุดการส่งต่อ Event
                
                const currentDropdown = this.nextElementSibling; // ดึงกล่อง .dropdown-content ที่อยู่ติดกัน
                const currentArrow = this.querySelector('.arrow');

                // ปิดอันอื่นก่อนเพื่อไม่ให้เมนูตีกันซ้อนกัน
                document.querySelectorAll('.dropdown-content').forEach(box => {
                    if (box !== currentDropdown) { box.classList.remove('show'); }
                });
                document.querySelectorAll('.arrow').forEach(arr => {
                    if (arr !== currentArrow) { arr.classList.remove('rotate-arrow'); }
                });

                // สลับคลาสเปิด/ปิดของตัวเอง
                currentDropdown.classList.toggle('show');
                currentArrow.classList.toggle('rotate-arrow');
            });
        });

        function closeAllDropdowns() {
            document.querySelectorAll('.dropdown-content').forEach(box => box.classList.remove('show'));
            document.querySelectorAll('.arrow').forEach(arr => arr.classList.remove('rotate-arrow'));
        }