let currentUser = null;
let loginModal;

// Initialize modal
document.addEventListener("DOMContentLoaded", function () {
    loginModal = new bootstrap.Modal(document.getElementById("loginModal"));
});

// Show login modal
function showLoginModal() {
    loginModal.show();
}



// Social login functions
function loginWithFacebook() {
    // Simulate Facebook login
    document.querySelector(".social-logins").innerHTML =
        '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Connecting to Facebook...</div>';

    setTimeout(() => {
        document.getElementById("userForm").style.display = "block";
        document.getElementById("email").value = "user@facebook.com";
        document.getElementById("username").value =
            "FacebookUser" + Math.floor(Math.random() * 1000);
        document.querySelector(".social-logins").style.display = "none";
    }, 1500);
}

function loginWithGoogle() {
    // Simulate Google login
    document.querySelector(".social-logins").innerHTML =
        '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Connecting to Google...</div>';

    setTimeout(() => {
        document.getElementById("userForm").style.display = "block";
        document.getElementById("email").value = "user@gmail.com";
        document.getElementById("username").value =
            "GoogleUser" + Math.floor(Math.random() * 1000);
        document.querySelector(".social-logins").style.display = "none";
    }, 1500);
}

// Complete registration
function completeRegistration() {
    const username = document.getElementById("username").value.trim();
    const email = document.getElementById("email").value.trim();
    const selectedPostcode = document.getElementById("postcodeSelect").value;

    if (!username || !email || !selectedPostcode) {
        alert("Please fill in all required fields");
        return;
    }

    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert("Please enter a valid email address");
        return;
    }

    // Store user data
    currentUser = {
        username: username,
        email: email,
        selectedPostcode: selectedPostcode,
        hasVoted: false,
    };

    // Update UI
    updateUIAfterLogin();

    // Close modal
    loginModal.hide();

    // Reset form
    resetForm();

    // Show success message
    alert(
        `Welcome ${username}! You are now registered and can vote for ${selectedPostcode}.`
    );
}

// Update UI after successful login
function updateUIAfterLogin() {
    // Show user info in navbar
    document.getElementById("userInfo").style.display = "inline-block";
    document.getElementById("userName").textContent = currentUser.username;

    // Hide login button
    document.getElementById("loginBtn").style.display = "none";

    // Update main vote button
    const mainVoteBtn = document.getElementById("mainVoteBtn");
    mainVoteBtn.disabled = false;
    mainVoteBtn.innerHTML = `<i class="fas fa-heart me-1"></i>Vote for ${currentUser.selectedPostcode}`;
    mainVoteBtn.style.background = "var(--chaotic-red)";
}

// Cast vote function
function castVote(postcode) {
    if (currentUser.hasVoted) {
        alert("You have already voted! Thank you for participating.");
        return;
    }

    // Mark as voted
    currentUser.hasVoted = true;

    // Update main button
    const mainVoteBtn = document.getElementById("mainVoteBtn");
    mainVoteBtn.style.background = "var(--chaotic-dark)";
    mainVoteBtn.innerHTML = '<i class="fas fa-check me-1"></i>Vote Recorded!';
    mainVoteBtn.disabled = true;

    // Find and update the corresponding postcode row
    const postcodeRows = document.querySelectorAll(".postcode-row");
    postcodeRows.forEach((row) => {
        const postcodeText = row.querySelector(".postcode-name").textContent;
        if (postcodeText.includes(postcode)) {
            const currentElement = row.querySelector(".score-current");
            const currentScore = parseInt(
                currentElement.textContent.replace(/[^\d]/g, "")
            );
            const newScore = currentScore + 1;

            // Update score with animation
            currentElement.style.transform = "scale(1.1)";
            currentElement.style.transition = "transform 0.3s ease";

            setTimeout(() => {
                currentElement.innerHTML = `+${newScore.toLocaleString()}<div class="bonus-text">+1 New Vote</div>`;
                currentElement.style.transform = "scale(1)";
            }, 200);
        }
    });

    // Show success message with confetti effect
    showVoteSuccess(postcode);
}

// Show vote success with visual feedback
function showVoteSuccess(postcode) {
    // Create success notification
    const successDiv = document.createElement("div");
    successDiv.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show position-fixed"
                     style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Vote Recorded!</strong><br>
                    Thank you for voting for ${postcode}!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
    document.body.appendChild(successDiv);

    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = successDiv.querySelector(".alert");
        if (alert) {
            alert.classList.remove("show");
            setTimeout(() => successDiv.remove(), 300);
        }
    }, 5000);
}

// Reset form
function resetForm() {
    document.getElementById("userForm").style.display = "none";
    document.querySelector(".social-logins").style.display = "block";
    document.querySelector(".social-logins").innerHTML = `
                <a href="#" class="social-login-btn facebook-btn" onclick="loginWithFacebook()">
                    <i class="fab fa-facebook-f me-2"></i>Continue with Facebook
                </a>
                <a href="#" class="social-login-btn google-btn" onclick="loginWithGoogle()">
                    <i class="fab fa-google me-2"></i>Continue with Google
                </a>
            `;
    document.getElementById("username").value = "";
    document.getElementById("email").value = "";
    document.getElementById("postcodeSelect").value = "";
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            const headerOffset = 100;
            const elementPosition = target.offsetTop;
            const offsetPosition = elementPosition - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: "smooth",
            });
        }
    });
});

// Animation for postcode rows on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateX(0)";
        }
    });
}, observerOptions);

// Observe postcode rows for animation
document.querySelectorAll(".postcode-row").forEach((row, index) => {
    row.style.opacity = "0";
    row.style.transform = "translateX(-30px)";
    row.style.transition = `all 0.8s ease ${index * 0.1}s`;
    observer.observe(row);
});

// Counter animation for stats
function animateCounter(element, start, end, duration, suffix = "") {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const current = Math.floor(progress * (end - start) + start);
        element.innerHTML = current.toLocaleString() + suffix;
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Animate counters when stats section comes into view
const statsObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const statNumbers =
                    entry.target.querySelectorAll(".stat-number");
                const values = [4126, 47, 250, 12];
                const suffixes = ["", "", "K", ""];

                statNumbers.forEach((stat, index) => {
                    setTimeout(() => {
                        animateCounter(
                            stat,
                            0,
                            values[index],
                            2000,
                            suffixes[index]
                        );
                    }, index * 200);
                });
                statsObserver.unobserve(entry.target);
            }
        });
    },
    {
        threshold: 0.3,
    }
);

const statsSection = document.querySelector(".stats-section");
if (statsSection) {
    statsObserver.observe(statsSection);
}

// Feature card hover effects
document.querySelectorAll(".feature-card").forEach((card) => {
    card.addEventListener("mouseenter", function () {
        this.style.boxShadow = "0 15px 35px rgba(0,0,0,0.2)";
    });

    card.addEventListener("mouseleave", function () {
        this.style.boxShadow = "0 5px 15px rgba(0,0,0,0.08)";
    });
});

