
 // Cookie Consent Button
document.addEventListener('DOMContentLoaded', function () {
    const cookieBtn = document.querySelector('.cookie-btn');
    const cookieConsent = document.querySelector('.cookie-consent');

    if (cookieBtn && cookieConsent) {
        cookieBtn.addEventListener('click', () => {
            cookieConsent.style.display = 'none';
        });
    }

    // Learn More Hover Animation (Desktop Only)
    if (window.innerWidth > 768) {
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            const learnMoreBtn = card.querySelector('.learn-more-btn');
            if (learnMoreBtn) {
                learnMoreBtn.style.opacity = '0';
                learnMoreBtn.style.transform = 'translateY(10px)';
                learnMoreBtn.style.transition = 'all 0.3s ease';

                card.addEventListener('mouseenter', () => {
                    learnMoreBtn.style.opacity = '1';
                    learnMoreBtn.style.transform = 'translateY(0)';
                });

                card.addEventListener('mouseleave', () => {
                    learnMoreBtn.style.opacity = '0';
                    learnMoreBtn.style.transform = 'translateY(10px)';
                });
            }
        });
    }

    const unitSystem = document.getElementById("unitSystem");
    const metricInputs = document.getElementById("metricInputs");
    const imperialInputs = document.getElementById("imperialInputs");

    unitSystem.addEventListener("change", function () {
        if (this.value === "metric") {
            metricInputs.style.display = "flex";
            imperialInputs.style.display = "none";
        } else {
            metricInputs.style.display = "none";
            imperialInputs.style.display = "flex";
        }
    });

    const bmiForm = document.getElementById("bmiForm");
    if (bmiForm) {
        bmiForm.addEventListener("submit", function (event) {
            event.preventDefault();

            let bmi, category, weight, height;

            if (unitSystem.value === "metric") {
                weight = parseFloat(document.getElementById("weightMetric").value);
                height = parseFloat(document.getElementById("heightMetric").value) / 100;

                if (!weight || !height) {
                    alert("Please enter valid weight and height.");
                    return;
                }

                bmi = weight / (height * height);
            } else {
                const stone = parseFloat(document.getElementById("stone").value) || 0;
                const pound = parseFloat(document.getElementById("pound").value) || 0;
                const feet = parseFloat(document.getElementById("feet").value) || 0;
                const inches = parseFloat(document.getElementById("inches").value) || 0;

                const totalPounds = (stone * 14) + pound;
                const totalInches = (feet * 12) + inches;

                if (!totalPounds || !totalInches) {
                    alert("Please enter valid weight and height.");
                    return;
                }

                bmi = (totalPounds * 703) / (totalInches * totalInches);

                // convert to metric for consistent target weight calc
                weight = totalPounds * 0.453592; // lb to kg
                height = totalInches * 0.0254; // in to m
            }

            bmi = bmi.toFixed(1);

            if (bmi < 18.5) category = "Underweight";
            else if (bmi < 24.9) category = "Normal weight";
            else if (bmi < 29.9) category = "Overweight";
            else category = "Obese";

            let newWeight = (weight * 0.85).toFixed(1);
            let newBmi = (newWeight / (height * height)).toFixed(1);

            document.getElementById("currentBmi").innerText = bmi;
            document.getElementById("bmiCategory").innerText = category;
            document.getElementById("targetWeight").innerText = `${newWeight} kg`;
            document.getElementById("targetBmi").innerText = newBmi;

            document.getElementById("bmiResults").style.display = "block";
        });
    }


    // Scroll Nav Visibility Toggle
    const scrollNav = document.getElementById('scrollNav');
    const heroSection = document.querySelector('.hero-wrapper');

    if (scrollNav && heroSection) {
        window.addEventListener('scroll', () => {
            scrollNav.style.display = window.scrollY > 100 ? 'block' : 'none';
        });
    }

    // Navbar Toggle Logic for both navbars
    const toggles = [
        { btn: "#custom-open-btn", menu: "#navbarNav" },
        { btn: "#custom-open-btn-scrolled", menu: "#navbarNavScrolled" }
    ];

    toggles.forEach(toggle => {
        const btn = document.querySelector(toggle.btn);
        const menu = document.querySelector(toggle.menu);
        if (btn && menu) {
            btn.addEventListener("click", () => {
                menu.classList.toggle("show");
            });
        }
    });
});
