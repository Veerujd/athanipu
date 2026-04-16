<?php
$page_title = "Login | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/clg.jpeg'); height: 300px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">LOGIN</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 48px; margin-bottom: 0;">Portal Access</h1>
        </div>
    </section>

    <!-- Login Section -->
    <section class="section-padding" style="background-color: var(--light-bg);">
        <div class="container" style="max-width: 550px;">
            <div class="reveal" style="background: white; padding: 60px 40px; box-shadow: 0 30px 60px rgba(0,0,0,0.06); border-radius: 4px; border-top: 5px solid var(--primary);">
                <div style="text-align: center; margin-bottom: 40px;">
                    <i class="fas fa-university" style="font-size: 50px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 10px;">Login to Portal</h2>
                    <p id="loginSubtitle">Please select your role to continue</p>
                </div>

                <!-- Role Selector -->
                <div style="display: flex; gap: 10px; margin-bottom: 40px; justify-content: center;">
                    <button class="role-btn active" data-role="student">Student</button>
                    <button class="role-btn" data-role="faculty">Faculty</button>
                    <button class="role-btn" data-role="admin">Admin</button>
                </div>

                <form id="contactForm">
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 700; font-size: 14px; text-transform: uppercase; color: var(--primary);">Username / Registration ID</label>
                        <input type="text" placeholder="Enter your ID" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none; transition: 0.3s;" required>
                    </div>
                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 700; font-size: 14px; text-transform: uppercase; color: var(--primary);">Password</label>
                        <input type="password" placeholder="••••••••" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none; transition: 0.3s;" required>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; font-size: 14px;">
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox"> Remember Access
                        </label>
                        <a href="#" style="color: var(--primary); font-weight: 700;">Forgot Credentials?</a>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 20px; font-size: 16px;" id="loginBtn">Student Portal Login</button>
                </form>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const roleBtns = document.querySelectorAll('.role-btn');
            const loginBtn = document.querySelector('#loginBtn');
            const loginSubtitle = document.querySelector('#loginSubtitle');

            roleBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    roleBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    
                    const role = btn.getAttribute('data-role');
                    loginBtn.textContent = role.charAt(0).toUpperCase() + role.slice(1) + ' Portal Login';
                    loginSubtitle.textContent = 'Welcome back, ' + role + '!';
                    
                    if(role === 'admin') {
                        loginBtn.style.backgroundColor = '#002147';
                    } else {
                        loginBtn.style.backgroundColor = '#f8b81d';
                    }
                });
            });

            // Role from URL
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.get('role')) {
                const target = document.querySelector(`.role-btn[data-role="${urlParams.get('role')}"]`);
                if(target) target.click();
            }
        });
    </script>

    <style>
        .role-btn {
            background: #f8f9fa;
            border: 1px solid var(--border-color);
            padding: 10px 25px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }
        .role-btn.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }
        .reveal { opacity: 1; transform: none; }
        input:focus { border-color: var(--accent) !important; box-shadow: 0 0 10px rgba(248, 184, 29, 0.1); }
    </style>

<?php include 'includes/footer.php'; ?>
