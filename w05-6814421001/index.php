<?php
// กำหนดค่าเริ่มต้นสำหรับตัวแปรทั้ง 8 รายการ
$fullname = $birthdate = $gender = $email = $phone = $emergency = $member_type = "";
$skills = [];
$age = 0;

// ฟังก์ชันกรองข้อมูลขั้นต้น (ตัดช่องว่าง, ลบ backslash, ป้องกัน XSS)
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = test_input($_POST["fullname"] ?? "");
    $birthdate = test_input($_POST["birthdate"] ?? "");
    $gender = test_input($_POST["gender"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $phone = test_input($_POST["phone"] ?? "");
    $emergency = test_input($_POST["emergency"] ?? "");
    $member_type = test_input($_POST["member-type"] ?? "");

    if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
        foreach ($_POST["skills"] as $item) {
            $skills[] = test_input($item);
        }
    }

    // คำนวณอายุอัตโนมัติจากวันเกิด
    if (!empty($birthdate)) {
        $dob = new DateTime($birthdate);
        $now = new DateTime();
        $age = $now->diff($dob)->y;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chondet Aquatic Club — ยืนยันข้อมูลสมาชิก</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Prompt', sans-serif; }
        #poolCanvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 25px 50px -12px rgba(2, 132, 199, 0.18), 0 0 0 1px rgba(255, 255, 255, 0.9) inset;
        }
        .card-3d-wrapper { perspective: 1000px; }
        .card-3d {
            transition: transform 0.15s ease-out;
            transform-style: preserve-3d;
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card {
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-sky-50 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden select-none">

    <!-- พื้นหลัง Canvas สระว่ายน้ำแบบ Interactive -->
    <canvas id="poolCanvas"></canvas>

    <!-- กล่องหลัก -->
    <div class="relative z-10 glass-panel rounded-[2rem] w-full max-w-xl overflow-hidden my-6 animate-card">

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['final_confirm'])): ?>
        
        <!-- สถานะที่ 2: ยืนยันสำเร็จ + ออกบัตรสมาชิก 3D -->
        <?php $is_vip = ($member_type == '10000'); ?>

        <div class="bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 px-8 py-6 text-white text-center relative overflow-hidden">
            <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/15 rounded-full blur-lg"></div>
            <div class="w-14 h-14 bg-white text-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg rotate-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold tracking-tight">ออกบัตรสมาชิกสำเร็จ!</h2>
            <p class="text-emerald-50 text-xs mt-1">ยินดีต้อนรับสู่ Chondet Aquatic Club</p>
        </div>

        <div class="p-8 text-center">
            <p class="text-xs text-sky-600 mb-4">เลื่อนเมาส์บนบัตรสมาชิกเพื่อดูเอฟเฟกต์ 3 มิติ</p>

            <!-- บัตรสมาชิก 3D Interactive -->
            <div class="card-3d-wrapper">
                <div id="memberCard3D" class="card-3d rounded-2xl p-6 text-left text-white shadow-2xl relative overflow-hidden border <?php echo $is_vip ? 'bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950 border-amber-400/50' : 'bg-gradient-to-br from-sky-500 via-blue-600 to-cyan-600 border-white/30'; ?>">
                    
                    <div id="cardGlare" class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-200" style="background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.35), transparent 65%);"></div>

                    <div class="absolute -right-10 -top-10 w-36 h-36 rounded-full <?php echo $is_vip ? 'bg-amber-400/10' : 'bg-white/10'; ?>"></div>
                    <div class="absolute -left-8 -bottom-12 w-32 h-32 rounded-full <?php echo $is_vip ? 'bg-blue-400/10' : 'bg-cyan-300/15'; ?>"></div>

                    <!-- ส่วนหัวบัตร -->
                    <div class="flex justify-between items-center mb-5 relative z-10">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg <?php echo $is_vip ? 'bg-amber-400/20 text-amber-300' : 'bg-white/20 text-white'; ?> flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 16c2.5 0 2.5-1.5 5-1.5s2.5 1.5 5 1.5 2.5-1.5 5-1.5 2.5 1.5 5 1.5M2 20c2.5 0 2.5-1.5 5-1.5s2.5 1.5 5 1.5 2.5-1.5 5-1.5 2.5 1.5 5 1.5"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-widest <?php echo $is_vip ? 'text-amber-300' : 'text-sky-100'; ?>">Chondet Aquatic</span>
                                <span class="block text-[9px] text-white/70">Official Member Pass</span>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 text-xs px-3 py-1 rounded-full font-bold <?php echo $is_vip ? 'bg-gradient-to-r from-amber-300 to-yellow-500 text-slate-950 shadow-md' : 'bg-white/20 text-white border border-white/25'; ?>">
                            <?php if ($is_vip): ?>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                VIP PASS
                            <?php else: ?>
                                STANDARD
                            <?php endif; ?>
                        </span>
                    </div>

                    <!-- ส่วนกลางบัตร: รูปโปรไฟล์คน + ชื่อ + อายุ/เพศ -->
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="w-16 h-20 rounded-xl <?php echo $is_vip ? 'bg-gradient-to-b from-slate-700 to-slate-800 border-amber-400/70' : 'bg-gradient-to-b from-sky-100 to-sky-200 border-white/80'; ?> border-2 shadow-inner flex flex-col items-center justify-end overflow-hidden shrink-0">
                            <svg class="w-14 h-14 <?php echo $is_vip ? 'text-amber-300' : 'text-sky-600'; ?> translate-y-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] uppercase tracking-wider <?php echo $is_vip ? 'text-amber-200/80' : 'text-sky-100'; ?>">Member Name</p>
                            <h3 class="text-lg font-bold truncate leading-snug"><?php echo $fullname; ?></h3>
                            <p class="text-xs text-white/85 mt-0.5">เพศ: <?php echo $gender; ?> • อายุ: <?php echo $age; ?> ปี</p>
                            <div class="mt-1.5 inline-block bg-black/20 px-2 py-0.5 rounded text-[11px] font-mono tracking-widest <?php echo $is_vip ? 'text-amber-300' : 'text-sky-100'; ?>">
                                NO. CD-<?php echo date('Y') . rand(1000, 9999); ?>
                            </div>
                        </div>
                    </div>

                    <!-- ส่วนท้ายบัตร -->
                    <div class="mt-5 pt-3 border-t <?php echo $is_vip ? 'border-amber-400/20' : 'border-white/20'; ?> flex justify-between items-center text-xs relative z-10">
                        <span class="flex items-center gap-1.5 text-white/90">
                            <svg class="w-3.5 h-3.5 <?php echo $is_vip ? 'text-amber-300' : 'text-sky-200'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <?php echo $phone; ?>
                        </span>
                        <span class="font-bold <?php echo $is_vip ? 'text-amber-300' : 'text-white'; ?>">
                            ฿<?php echo number_format((int)$member_type); ?> / ปี
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" onclick="window.print()"
                    class="bg-sky-500 hover:bg-sky-600 text-white font-semibold py-3 rounded-xl shadow-md transition flex items-center justify-center gap-1.5 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    พิมพ์บัตรสมาชิก
                </button>

                <a href="W05.php" class="bg-sky-100 hover:bg-sky-200 text-sky-800 font-semibold py-3 rounded-xl transition flex items-center justify-center gap-1.5 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    สมัครเพิ่มใหม่
                </a>
            </div>
        </div>

    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        
        <!-- สถานะที่ 1: แสดงผลข้อมูลที่รับมาทั้งหมด 8 รายการ เพื่อตรวจสอบก่อนยืนยัน -->
        <?php
            $member_label = ($member_type == '10000') ? 'สมาชิกพรีเมียม VIP (10,000 บาท/ปี)' : 'สมาชิกปกติ Standard (2,000 บาท/ปี)';
        ?>

        <div class="bg-gradient-to-br from-sky-500 via-blue-600 to-cyan-500 px-8 pt-7 pb-6 text-white relative overflow-hidden">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md px-3 py-1 rounded-full text-[11px] font-medium tracking-wide uppercase mb-2 border border-white/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-200"></span>
                        Step 2 • Verification
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight">สรุปข้อมูลผู้สมัคร (8 รายการ)</h1>
                    <p class="text-sky-100/90 text-xs mt-1">กรุณาตรวจสอบรายละเอียดทั้งหมดก่อนกดยืนยัน</p>
                </div>

                <div class="w-13 h-13 p-2.5 bg-white/15 backdrop-blur-md rounded-2xl border border-white/25 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-2 text-xs relative z-10">
                <div class="bg-white/20 text-white font-medium py-1.5 px-3 rounded-xl flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <span>กรอกข้อมูลครบ 8 รายการ</span>
                </div>
                <div class="bg-white text-sky-700 font-semibold py-1.5 px-3 rounded-xl flex items-center justify-center gap-2 shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-[11px] font-bold">2</span>
                    <span>ตรวจสอบ & ออกบัตร</span>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="bg-white/85 rounded-2xl p-5 border border-sky-100 space-y-3 text-sm shadow-sm">
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">1. ชื่อ-นามสกุล</span>
                    <span class="font-semibold text-sky-950"><?php echo $fullname; ?></span>
                </div>
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">2. วันเดือนปีเกิด</span>
                    <span class="font-semibold text-sky-950"><?php echo date("d/m/Y", strtotime($birthdate)); ?> (อายุ <?php echo $age; ?> ปี)</span>
                </div>
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">3. เพศ</span>
                    <span class="font-semibold text-sky-950"><?php echo $gender; ?></span>
                </div>
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">4. อีเมลติดต่อ</span>
                    <span class="font-semibold text-sky-950"><?php echo $email; ?></span>
                </div>
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">5. เบอร์โทรศัพท์</span>
                    <span class="font-semibold text-sky-950"><?php echo $phone; ?></span>
                </div>
                <div class="flex justify-between items-center border-b border-sky-100 pb-2.5">
                    <span class="text-sky-600">6. ผู้ติดต่อฉุกเฉิน</span>
                    <span class="font-semibold text-sky-950"><?php echo $emergency; ?></span>
                </div>
                <div class="border-b border-sky-100 pb-2.5">
                    <span class="block text-sky-600 mb-1.5">7. ทักษะการว่ายน้ำและความต้องการ</span>
                    <div class="flex flex-wrap gap-1.5">
                        <?php foreach ($skills as $s): ?>
                            <span class="bg-sky-100 text-sky-800 text-xs font-medium px-2.5 py-1 rounded-lg">✓ <?php echo $s; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <span class="text-sky-600">8. ประเภทสมาชิก</span>
                    <span class="font-bold text-blue-600 bg-blue-50 border border-blue-200 px-3 py-1 rounded-lg text-xs"><?php echo $member_label; ?></span>
                </div>
            </div>

            <!-- ฟอร์มยืนยันข้อมูล -->
            <form action="index.php" method="post" class="mt-6">
                <input type="hidden" name="fullname" value="<?php echo $fullname; ?>">
                <input type="hidden" name="birthdate" value="<?php echo $birthdate; ?>">
                <input type="hidden" name="gender" value="<?php echo $gender; ?>">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <input type="hidden" name="phone" value="<?php echo $phone; ?>">
                <input type="hidden" name="emergency" value="<?php echo $emergency; ?>">
                <?php foreach ($skills as $s): ?>
                    <input type="hidden" name="skills[]" value="<?php echo $s; ?>">
                <?php endforeach; ?>
                <input type="hidden" name="member-type" value="<?php echo $member_type; ?>">
                <input type="hidden" name="final_confirm" value="1">

                <button type="submit"
                    class="w-full bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 hover:from-sky-600 hover:via-blue-700 hover:to-cyan-600 text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>ยืนยันข้อมูลและออกบัตรสมาชิก</span>
                </button>
            </form>

            <!-- ฟอร์มย้อนกลับไปแก้ไข (ส่งค่าเดิมทั้ง 8 รายการกลับไป) -->
            <form action="W05.php" method="post" class="mt-3">
                <input type="hidden" name="fullname" value="<?php echo $fullname; ?>">
                <input type="hidden" name="birthdate" value="<?php echo $birthdate; ?>">
                <input type="hidden" name="gender" value="<?php echo $gender; ?>">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <input type="hidden" name="phone" value="<?php echo $phone; ?>">
                <input type="hidden" name="emergency" value="<?php echo $emergency; ?>">
                <?php foreach ($skills as $s): ?>
                    <input type="hidden" name="skills[]" value="<?php echo $s; ?>">
                <?php endforeach; ?>
                <input type="hidden" name="member-type" value="<?php echo $member_type; ?>">
                <input type="hidden" name="from_back" value="1">

                <button type="submit"
                    class="w-full bg-sky-100/80 hover:bg-sky-200/80 text-sky-700 font-medium py-3 rounded-xl transition text-sm flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path></svg>
                    <span>ย้อนกลับไปแก้ไขข้อมูล</span>
                </button>
            </form>
        </div>

    <?php else: ?>

        <div class="p-10 text-center">
            <div class="w-16 h-16 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-sky-950 mb-1">ยังไม่มีข้อมูลการลงทะเบียน</h3>
            <p class="text-sky-600 text-sm mb-6">กรุณากรอกแบบฟอร์มสมัครสมาชิกก่อนเข้าสู่หน้านี้</p>
            <a href="W05.php" class="inline-block bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-md transition">
                ไปหน้ากรอกแบบฟอร์ม
            </a>
        </div>

    <?php endif; ?>

    </div>

    <!-- สคริปต์บัตร 3D Interactive -->
    <script>
        const card3D = document.getElementById('memberCard3D');
        const glare = document.getElementById('cardGlare');
        if (card3D) {
            card3D.addEventListener('mousemove', (e) => {
                const rect = card3D.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -10;
                const rotateY = ((x - centerX) / centerX) * 10;

                card3D.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                glare.style.opacity = '1';
                glare.style.background = `radial-gradient(circle at ${x}px ${y}px, rgba(255,255,255,0.32), transparent 65%)`;
            });
            card3D.addEventListener('mouseleave', () => {
                card3D.style.transform = 'rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
                glare.style.opacity = '0';
            });
        }
    </script>

    <!-- สคริปต์ Canvas สระว่ายน้ำ Interactive -->
    <script>
        const canvas = document.getElementById('poolCanvas');
        const ctx = canvas.getContext('2d');
        let W, H, poolX, waterY;
        let ripples = [], splashes = [], bubbles = [];

        function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = window.innerHeight;
            poolX = Math.min(160, W * 0.14);
            waterY = H - 155;
        }
        window.addEventListener('resize', resize);
        resize();

        window.addEventListener('pointerdown', (e) => {
            if (e.clientX > poolX && e.clientY > waterY - 20) {
                ripples.push({ x: e.clientX, r: 2, maxR: 55, alpha: 0.8 });
                for (let i = 0; i < 8; i++) {
                    bubbles.push({
                        x: e.clientX + (Math.random() - 0.5) * 20,
                        y: Math.max(e.clientY, waterY + 10),
                        vy: -1 - Math.random() * 1.5,
                        r: 2 + Math.random() * 3,
                        alpha: 0.9
                    });
                }
            }
        });

        function createSplash(x, y, intensity = 1) {
            for (let i = 0; i < 16 * intensity; i++) {
                const angle = -Math.PI * (0.15 + Math.random() * 0.7);
                const speed = (2.5 + Math.random() * 4.5) * intensity;
                splashes.push({
                    x: x + (Math.random() - 0.5) * 14,
                    y: y,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,
                    r: 2 + Math.random() * 2.5,
                    alpha: 1
                });
            }
            ripples.push({ x: x, r: 4, maxR: 70 * intensity, alpha: 0.85 });
        }

        function drawStickman(x, y, bodyAngle, pose) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(bodyAngle);
            ctx.strokeStyle = '#0369a1';
            ctx.fillStyle = '#0369a1';
            ctx.lineWidth = 3.5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            const hipX = 0, hipY = 0;
            const shoulderX = Math.sin(pose.torsoBend) * 24;
            const shoulderY = -Math.cos(pose.torsoBend) * 24;
            const headX = shoulderX + Math.sin(pose.torsoBend * 1.1) * 11;
            const headY = shoulderY - Math.cos(pose.torsoBend * 1.1) * 11;

            ctx.beginPath();
            ctx.arc(headX, headY, 7, 0, Math.PI * 2);
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(hipX, hipY);
            ctx.lineTo(shoulderX, shoulderY);
            ctx.stroke();

            [pose.legL, pose.legR].forEach(leg => {
                const kneeX = hipX + Math.sin(leg.thigh) * 13;
                const kneeY = hipY + Math.cos(leg.thigh) * 13;
                const footX = kneeX + Math.sin(leg.thigh + leg.shin) * 13;
                const footY = kneeY + Math.cos(leg.thigh + leg.shin) * 13;
                ctx.beginPath();
                ctx.moveTo(hipX, hipY);
                ctx.lineTo(kneeX, kneeY);
                ctx.lineTo(footX, footY);
                ctx.stroke();
            });

            [pose.armL, pose.armR].forEach(arm => {
                const elbowX = shoulderX + Math.sin(arm.upper) * 12;
                const elbowY = shoulderY + Math.cos(arm.upper) * 12;
                const handX = elbowX + Math.sin(arm.upper + arm.fore) * 12;
                const handY = elbowY + Math.cos(arm.upper + arm.fore) * 12;
                ctx.beginPath();
                ctx.moveTo(shoulderX, shoulderY);
                ctx.lineTo(elbowX, elbowY);
                ctx.lineTo(handX, handY);
                ctx.stroke();
            });

            ctx.restore();
        }

        const cycleDuration = 8000;
        let startTime = null;
        let splashedThisCycle = false;

        function render(timestamp) {
            if (!startTime) startTime = timestamp;
            const elapsed = (timestamp - startTime) % cycleDuration;
            const t = elapsed / cycleDuration;
            if (t < 0.1) splashedThisCycle = false;

            ctx.clearRect(0, 0, W, H);

            const skyGrad = ctx.createLinearGradient(0, 0, 0, waterY);
            skyGrad.addColorStop(0, '#e0f2fe');
            skyGrad.addColorStop(1, '#f0f9ff');
            ctx.fillStyle = skyGrad;
            ctx.fillRect(0, 0, W, waterY);

            const boardEndX = poolX + 55;
            const boardY = waterY - 38;
            let sx = boardEndX - 8, sy = boardY - 25, bodyAngle = 0, boardBend = 0, alpha = 1;
            let pose = {
                torsoBend: 0,
                legL: { thigh: -0.08, shin: 0.08 },
                legR: { thigh: 0.08, shin: -0.05 },
                armL: { upper: 0.35, fore: -0.5 },
                armR: { upper: 0.25, fore: -0.4 }
            };

            if (t < 0.14) {
                const breathe = Math.sin(t * Math.PI * 16);
                pose.armL.upper = 0.35 + breathe * 0.08;
                pose.armR.upper = 0.25 - breathe * 0.08;
            } else if (t < 0.24) {
                const p = (t - 0.14) / 0.10;
                const bend = Math.sin(p * Math.PI);
                boardBend = bend * 9;
                sy = (boardY + boardBend) - 25 + bend * 8;
                pose.torsoBend = bend * 0.35;
                pose.legL = { thigh: 0.65 * bend, shin: -1.1 * bend };
                pose.legR = { thigh: 0.55 * bend, shin: -1.0 * bend };
                pose.armL = { upper: -0.6 * bend, fore: -0.2 };
                pose.armR = { upper: -0.5 * bend, fore: -0.2 };
            } else if (t < 0.44) {
                const p = (t - 0.24) / 0.20;
                boardBend = Math.sin(p * Math.PI * 5) * 4 * (1 - p);
                sx = (boardEndX - 8) + p * 170;
                sy = (boardY - 25) + (-240 * p + 310 * p * p);
                bodyAngle = -0.3 + p * 2.8;
                pose.torsoBend = 0.05;
                pose.legL = { thigh: 0.02, shin: 0 };
                pose.legR = { thigh: -0.02, shin: 0 };
                pose.armL = { upper: Math.PI - 0.05, fore: 0 };
                pose.armR = { upper: Math.PI + 0.05, fore: 0 };
            } else if (t < 0.54) {
                const p = (t - 0.44) / 0.10;
                if (!splashedThisCycle) {
                    splashedThisCycle = true;
                    createSplash(sx, waterY, 1.1);
                }
                const ease = 1 - Math.pow(1 - p, 2);
                sx = (boardEndX + 162) + ease * 65;
                sy = (waterY + 45) + ease * 28;
                bodyAngle = 2.5 - ease * 0.93;
                pose.armL = { upper: Math.PI - 0.05, fore: 0 };
                pose.armR = { upper: Math.PI + 0.05, fore: 0 };
            } else if (t < 0.90) {
                const p = (t - 0.54) / 0.36;
                sx = (boardEndX + 227) + p * Math.max(420, W * 0.55);
                sy = (waterY + 73) + Math.sin(p * Math.PI * 8) * 3.5;
                bodyAngle = Math.PI / 2 + Math.cos(p * Math.PI * 8) * 0.06;

                const stroke = elapsed * 0.011;
                pose.armL = { upper: stroke, fore: 0.35 };
                pose.armR = { upper: stroke + Math.PI, fore: 0.35 };

                const kick = Math.sin(elapsed * 0.026) * 0.35;
                pose.legL = { thigh: kick, shin: kick * 0.5 };
                pose.legR = { thigh: -kick, shin: -kick * 0.5 };

                if (p > 0.82) alpha = 1 - (p - 0.82) / 0.18;

                if (Math.random() < 0.25) {
                    bubbles.push({
                        x: sx - 15 + (Math.random() - 0.5) * 20,
                        y: sy + (Math.random() - 0.5) * 10,
                        vy: -0.8 - Math.random() * 0.8,
                        r: 1.5 + Math.random() * 2.5,
                        alpha: 0.8
                    });
                }
            } else {
                const p = (t - 0.90) / 0.10;
                alpha = Math.max(0, (p - 0.4) / 0.6);
            }

            if (sy < waterY + 5) {
                ctx.save();
                ctx.globalAlpha = alpha;
                drawStickman(sx, sy, bodyAngle, pose);
                ctx.restore();
            }

            ctx.save();
            ctx.beginPath();
            ctx.rect(poolX, waterY - 25, W - poolX, H - waterY + 25);
            ctx.clip();

            ctx.beginPath();
            ctx.moveTo(poolX, H);
            for (let x = poolX; x <= W; x += 15) {
                const wy = waterY - 4 + Math.sin(x * 0.02 - elapsed * 0.003) * 4;
                ctx.lineTo(x, wy);
            }
            ctx.lineTo(W, H);
            ctx.fillStyle = 'rgba(14, 165, 233, 0.22)';
            ctx.fill();

            if (sy >= waterY + 5) {
                ctx.save();
                ctx.globalAlpha = alpha * 0.85;
                drawStickman(sx, sy, bodyAngle, pose);
                ctx.restore();
            }

            const waterGrad = ctx.createLinearGradient(0, waterY, 0, H);
            waterGrad.addColorStop(0, 'rgba(56, 189, 248, 0.42)');
            waterGrad.addColorStop(1, 'rgba(2, 132, 199, 0.72)');

            ctx.beginPath();
            ctx.moveTo(poolX, H);
            for (let x = poolX; x <= W; x += 12) {
                const wy = waterY + Math.sin(x * 0.025 + elapsed * 0.004) * 4.5;
                ctx.lineTo(x, wy);
            }
            ctx.lineTo(W, H);
            ctx.fillStyle = waterGrad;
            ctx.fill();

            for (let i = 0; i < 5; i++) {
                const bx = poolX + 120 + i * 240 + Math.sin(elapsed * 0.001 + i) * 25;
                const beamGrad = ctx.createLinearGradient(bx, waterY, bx + 40, H);
                beamGrad.addColorStop(0, 'rgba(255, 255, 255, 0.18)');
                beamGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');
                ctx.fillStyle = beamGrad;
                ctx.beginPath();
                ctx.moveTo(bx, waterY);
                ctx.lineTo(bx + 55, waterY);
                ctx.lineTo(bx + 110, H);
                ctx.lineTo(bx + 35, H);
                ctx.closePath();
                ctx.fill();
            }

            ctx.beginPath();
            for (let x = poolX; x <= W; x += 12) {
                const wy = waterY + Math.sin(x * 0.025 + elapsed * 0.004) * 4.5;
                if (x === poolX) ctx.moveTo(x, wy);
                else ctx.lineTo(x, wy);
            }
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.75)';
            ctx.lineWidth = 2.5;
            ctx.stroke();

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.35)';
            ctx.lineWidth = 3.5;
            ctx.setLineDash([20, 15]);
            ctx.beginPath();
            ctx.moveTo(poolX + 30, H - 28);
            ctx.lineTo(W - 20, H - 28);
            ctx.stroke();
            ctx.setLineDash([]);

            for (let i = bubbles.length - 1; i >= 0; i--) {
                let b = bubbles[i];
                b.y += b.vy;
                b.x += Math.sin(b.y * 0.1) * 0.3;
                b.alpha -= 0.01;
                if (b.y < waterY || b.alpha <= 0) {
                    bubbles.splice(i, 1);
                } else {
                    ctx.beginPath();
                    ctx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 255, 255, ${b.alpha})`;
                    ctx.fill();
                }
            }

            for (let i = ripples.length - 1; i >= 0; i--) {
                let rp = ripples[i];
                rp.r += 1.4;
                rp.alpha -= 0.02;
                if (rp.alpha <= 0) {
                    ripples.splice(i, 1);
                } else {
                    ctx.beginPath();
                    ctx.ellipse(rp.x, waterY + 2, rp.r, rp.r * 0.25, 0, 0, Math.PI * 2);
                    ctx.strokeStyle = `rgba(255, 255, 255, ${rp.alpha})`;
                    ctx.lineWidth = 2;
                    ctx.stroke();
                }
            }

            ctx.restore();

            for (let i = splashes.length - 1; i >= 0; i--) {
                let sp = splashes[i];
                sp.x += sp.vx;
                sp.y += sp.vy;
                sp.vy += 0.22;
                sp.alpha -= 0.025;
                if (sp.alpha <= 0) {
                    splashes.splice(i, 1);
                } else {
                    ctx.beginPath();
                    ctx.arc(sp.x, sp.y, sp.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 255, 255, ${sp.alpha})`;
                    ctx.fill();
                }
            }

            const concreteTop = waterY - 14;
            const wallGrad = ctx.createLinearGradient(0, concreteTop, poolX, concreteTop);
            wallGrad.addColorStop(0, '#e0f2fe');
            wallGrad.addColorStop(1, '#bae6fd');
            ctx.fillStyle = wallGrad;
            ctx.fillRect(0, concreteTop, poolX, H - concreteTop);

            ctx.strokeStyle = 'rgba(125, 211, 252, 0.6)';
            ctx.lineWidth = 1.5;
            for (let y = concreteTop + 45; y < H; y += 45) {
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.lineTo(poolX, y);
                ctx.stroke();
            }
            ctx.beginPath();
            ctx.moveTo(poolX * 0.5, concreteTop + 14);
            ctx.lineTo(poolX * 0.5, H);
            ctx.stroke();

            ctx.fillStyle = '#7dd3fc';
            ctx.beginPath();
            ctx.roundRect(-4, concreteTop, poolX + 8, 14, 5);
            ctx.fill();

            const baseStartX = Math.max(25, poolX - 110);
            ctx.fillStyle = '#0ea5e9';
            ctx.beginPath();
            ctx.moveTo(baseStartX + 10, concreteTop);
            ctx.lineTo(baseStartX + 25, boardY + 4);
            ctx.lineTo(baseStartX + 70, boardY + 4);
            ctx.lineTo(baseStartX + 80, concreteTop);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#0284c7';
            ctx.beginPath();
            ctx.roundRect(baseStartX, concreteTop - 5, 90, 6, 3);
            ctx.fill();

            ctx.strokeStyle = '#38bdf8';
            ctx.fillStyle = '#ffffff';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(baseStartX + 10, boardY);
            ctx.quadraticCurveTo(baseStartX + 80, boardY + boardBend * 0.3, boardEndX, boardY + boardBend);
            ctx.lineTo(boardEndX, boardY + boardBend + 6);
            ctx.quadraticCurveTo(baseStartX + 80, boardY + boardBend * 0.3 + 6, baseStartX + 10, boardY + 6);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();

            requestAnimationFrame(render);
        }

        requestAnimationFrame(render);
    </script>
</body>
</html>