<?php
// กำหนดค่าเริ่มต้นสำหรับตัวแปรทั้ง 8 รายการ
$fullname = $birthdate = $gender = $email = $phone = $emergency = $member_type = "";
$skills = [];
$errors = [];

// ฟังก์ชันตรวจสอบและกรองข้อมูลขั้นต้น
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
    
    // รับค่า Checkbox (Array) และกรองทีละรายการ
    if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
        foreach ($_POST["skills"] as $item) {
            $skills[] = test_input($item);
        }
    }

    // หากเป็นการกดส่งฟอร์ม (ไม่ใช่กดย้อนกลับมาจากหน้า index.php)
    if (!isset($_POST['from_back'])) {
        // 1. ตรวจสอบชื่อ-นามสกุล
        if (empty($fullname)) {
            $errors['fullname'] = "กรุณากรอกชื่อ-นามสกุล";
        } elseif (!preg_match("/^[a-zA-Zก-๙\s]+$/u", $fullname)) {
            $errors['fullname'] = "ชื่อ-นามสกุล ต้องเป็นตัวอักษรภาษาไทยหรืออังกฤษเท่านั้น";
        }

        // 2. ตรวจสอบวันเดือนปีเกิด
        if (empty($birthdate)) {
            $errors['birthdate'] = "กรุณาระบุวันเดือนปีเกิด";
        } elseif ($birthdate >= date("Y-m-d")) {
            $errors['birthdate'] = "วันเกิดต้องไม่ใช่วันปัจจุบันหรืออนาคต";
        }

        // 3. ตรวจสอบเพศ
        if (empty($gender) || !in_array($gender, ['ชาย', 'หญิง', 'ไม่ระบุ'])) {
            $errors['gender'] = "กรุณาเลือกเพศ";
        }

        // 4. ตรวจสอบอีเมล
        if (empty($email)) {
            $errors['email'] = "กรุณากรอกอีเมล";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "รูปแบบอีเมลไม่ถูกต้อง (เช่น name@example.com)";
        }

        // 5. ตรวจสอบเบอร์โทรศัพท์
        if (empty($phone)) {
            $errors['phone'] = "กรุณากรอกเบอร์โทรศัพท์";
        } elseif (!preg_match("/^0[0-9]{8,9}$/", $phone)) {
            $errors['phone'] = "กรุณากรอกเบอร์โทรศัพท์เป็นตัวเลข 9-10 หลัก (ขึ้นต้นด้วย 0)";
        }

        // 6. ตรวจสอบผู้ติดต่อฉุกเฉิน
        if (empty($emergency)) {
            $errors['emergency'] = "กรุณาระบุชื่อและเบอร์ผู้ติดต่อกรณีฉุกเฉิน";
        }

        // 7. ตรวจสอบความสามารถในการว่ายน้ำ (ต้องเลือกอย่างน้อย 1 ข้อ)
        if (empty($skills)) {
            $errors['skills'] = "กรุณาเลือกทักษะการว่ายน้ำอย่างน้อย 1 รายการ";
        }

        // 8. ตรวจสอบประเภทสมาชิก
        if (empty($member_type) || !in_array($member_type, ['2000', '10000'])) {
            $errors['member_type'] = "กรุณาเลือกประเภทบัตรสมาชิก";
        }

        // หากผ่านการตรวจสอบทั้งหมด ส่งต่อไปยังหน้า index.php
        if (empty($errors)) {
            $skills_inputs = "";
            foreach ($skills as $s) {
                $skills_inputs .= '<input type="hidden" name="skills[]" value="' . $s . '">';
            }

            echo '<form id="redirectForm" action="index.php" method="post">
                    <input type="hidden" name="fullname" value="' . $fullname . '">
                    <input type="hidden" name="birthdate" value="' . $birthdate . '">
                    <input type="hidden" name="gender" value="' . $gender . '">
                    <input type="hidden" name="email" value="' . $email . '">
                    <input type="hidden" name="phone" value="' . $phone . '">
                    <input type="hidden" name="emergency" value="' . $emergency . '">
                    ' . $skills_inputs . '
                    <input type="hidden" name="member-type" value="' . $member_type . '">
                  </form>
                  <script>document.getElementById("redirectForm").submit();</script>';
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chondet Aquatic Club — ลงทะเบียนสมาชิก (8 รายการ)</title>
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

    <!-- ป้ายแนะนำเล็กๆ มุมขวาบน -->
    <div class="fixed top-4 right-4 z-10 hidden sm:flex items-center gap-2 bg-white/75 backdrop-blur-md px-3.5 py-1.5 rounded-full text-xs text-sky-700 border border-white shadow-sm pointer-events-none">
        <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span>
        <span>ลองคลิกที่ผิวน้ำด้านล่างดูสิ!</span>
    </div>

    <!-- กล่องฟอร์มหลัก (ขยายความกว้างเป็น max-w-xl เพื่อรองรับ 8 ช่องอย่างสวยงาม) -->
    <div class="relative z-10 glass-panel rounded-[2rem] w-full max-w-xl overflow-hidden my-6 animate-card">
        
        <!-- แถบหัวการ์ด -->
        <div class="bg-gradient-to-br from-sky-500 via-blue-600 to-cyan-500 px-8 pt-7 pb-6 text-white relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
            <div class="absolute left-1/2 -bottom-12 w-32 h-32 bg-cyan-300/20 rounded-full blur-lg"></div>

            <div class="flex items-center justify-between relative z-10">
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md px-3 py-1 rounded-full text-[11px] font-medium tracking-wide uppercase mb-2 border border-white/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-200"></span>
                        Chondet Aquatic Club
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight">แบบฟอร์มสมัครสมาชิกสระว่ายน้ำ</h1>
                    <p class="text-sky-100/90 text-xs mt-1">กรุณากรอกข้อมูลให้ครบถ้วนทั้ง 8 รายการเพื่อออกบัตรสมาชิก</p>
                </div>

                <div class="w-13 h-13 p-2.5 bg-white/15 backdrop-blur-md rounded-2xl border border-white/25 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="15" cy="6" r="2.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 13l4-3 4 2 4-3M2 17c2.5 0 2.5-1.5 5-1.5s2.5 1.5 5 1.5 2.5-1.5 5-1.5 2.5 1.5 5 1.5M2 21c2.5 0 2.5-1.5 5-1.5s2.5 1.5 5 1.5 2.5-1.5 5-1.5 2.5 1.5 5 1.5"/>
                    </svg>
                </div>
            </div>

            <!-- Step Indicator -->
            <div class="mt-6 grid grid-cols-2 gap-2 text-xs relative z-10">
                <div class="bg-white text-sky-700 font-semibold py-1.5 px-3 rounded-xl flex items-center justify-center gap-2 shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center text-[11px] font-bold">1</span>
                    <span>กรอกข้อมูล (8 รายการ)</span>
                </div>
                <div class="bg-white/15 text-white/80 font-medium py-1.5 px-3 rounded-xl flex items-center justify-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-white/20 text-white flex items-center justify-center text-[11px]">2</span>
                    <span>ตรวจสอบ & ออกบัตร</span>
                </div>
            </div>
        </div>

        <!-- ฟอร์มกรอกข้อมูล 8 รายการ -->
        <form action="W05.php" method="post" class="p-8 space-y-4">
            
            <!-- รายการที่ 1: ชื่อ - นามสกุล -->
            <div>
                <label for="fullname" class="block text-xs font-semibold text-sky-800 mb-1">1. ชื่อ - นามสกุล <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    <input type="text" name="fullname" id="fullname" required
                        pattern="[A-Za-zก-๙\s]+"
                        title="กรุณากรอกเฉพาะตัวอักษรภาษาไทยหรือภาษาอังกฤษเท่านั้น"
                        placeholder="เช่น นภัสสร วงศ์สุวรรณ"
                        value="<?php echo $fullname; ?>"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border <?php echo isset($errors['fullname']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                </div>
                <?php if (isset($errors['fullname'])): ?>
                    <p class="text-xs text-rose-500 mt-1"><?php echo $errors['fullname']; ?></p>
                <?php endif; ?>
            </div>

            <!-- รายการที่ 2 และ 3: วันเดือนปีเกิด + เพศ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="birthdate" class="block text-xs font-semibold text-sky-800 mb-1">2. วันเดือนปีเกิด <span class="text-rose-500">*</span></label>
                    <input type="date" name="birthdate" id="birthdate" required
                        max="<?php echo date('Y-m-d', strtotime('-1 day')); ?>"
                        value="<?php echo $birthdate; ?>"
                        class="w-full px-3.5 py-2.5 rounded-xl border <?php echo isset($errors['birthdate']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                    <?php if (isset($errors['birthdate'])): ?>
                        <p class="text-xs text-rose-500 mt-1"><?php echo $errors['birthdate']; ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="gender" class="block text-xs font-semibold text-sky-800 mb-1">3. เพศ <span class="text-rose-500">*</span></label>
                    <select name="gender" id="gender" required
                        class="w-full px-3.5 py-2.5 rounded-xl border <?php echo isset($errors['gender']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                        <option value="" disabled <?php if ($gender == "") echo "selected"; ?>>-- เลือกเพศ --</option>
                        <option value="ชาย" <?php if ($gender == "ชาย") echo "selected"; ?>>ชาย</option>
                        <option value="หญิง" <?php if ($gender == "หญิง") echo "selected"; ?>>หญิง</option>
                        <option value="ไม่ระบุ" <?php if ($gender == "ไม่ระบุ") echo "selected"; ?>>ไม่ระบุ</option>
                    </select>
                    <?php if (isset($errors['gender'])): ?>
                        <p class="text-xs text-rose-500 mt-1"><?php echo $errors['gender']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- รายการที่ 4 และ 5: อีเมล + เบอร์โทรศัพท์ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-sky-800 mb-1">4. อีเมลติดต่อ <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </span>
                        <input type="email" name="email" id="email" required placeholder="member@email.com"
                            value="<?php echo $email; ?>"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border <?php echo isset($errors['email']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                    </div>
                    <?php if (isset($errors['email'])): ?>
                        <p class="text-xs text-rose-500 mt-1"><?php echo $errors['email']; ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-sky-800 mb-1">5. เบอร์โทรศัพท์ <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </span>
                        <input type="tel" name="phone" id="phone" required
                            pattern="0[0-9]{8,9}"
                            maxlength="10"
                            title="กรุณากรอกเบอร์โทรศัพท์ตัวเลข 9-10 หลัก (ขึ้นต้นด้วย 0)"
                            placeholder="0812345678"
                            value="<?php echo $phone; ?>"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border <?php echo isset($errors['phone']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                    </div>
                    <?php if (isset($errors['phone'])): ?>
                        <p class="text-xs text-rose-500 mt-1"><?php echo $errors['phone']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- รายการที่ 6: ผู้ติดต่อกรณีฉุกเฉิน -->
            <div>
                <label for="emergency" class="block text-xs font-semibold text-sky-800 mb-1">6. ชื่อและเบอร์ติดต่อกรณีฉุกเฉิน <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sky-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </span>
                    <input type="text" name="emergency" id="emergency" required
                        placeholder="เช่น คุณแม่สมศรี (089-999-8888)"
                        value="<?php echo $emergency; ?>"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border <?php echo isset($errors['emergency']) ? 'border-rose-400 bg-rose-50/70' : 'border-sky-200 bg-white/75'; ?> focus:outline-none focus:ring-2 focus:ring-sky-400 text-sky-950 text-sm transition">
                </div>
                <?php if (isset($errors['emergency'])): ?>
                    <p class="text-xs text-rose-500 mt-1"><?php echo $errors['emergency']; ?></p>
                <?php endif; ?>
            </div>

            <!-- รายการที่ 7: ทักษะความสามารถในการว่ายน้ำ (Checkbox เลือกได้หลายข้อ) -->
            <div>
                <label class="block text-xs font-semibold text-sky-800 mb-1.5">7. ทักษะการว่ายน้ำและความต้องการ (เลือกได้มากกว่า 1 ข้อ) <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 bg-white/60 p-3.5 rounded-xl border <?php echo isset($errors['skills']) ? 'border-rose-400' : 'border-sky-200/80'; ?>">
                    <?php
                        $skill_options = [
                            "ว่ายน้ำท่าฟรีสไตล์ได้",
                            "ว่ายน้ำในสระลึกได้",
                            "ว่ายน้ำไม่เป็น (ขอใช้โซนน้ำตื้น)",
                            "สนใจสมัครคอร์สเรียนกับครูฝึก"
                        ];
                        foreach ($skill_options as $idx => $opt):
                            $checked = in_array($opt, $skills) ? "checked" : "";
                    ?>
                    <label for="skill_<?php echo $idx; ?>" class="flex items-center gap-2 text-xs text-sky-900 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="skills[]" id="skill_<?php echo $idx; ?>" value="<?php echo $opt; ?>" <?php echo $checked; ?>
                            class="w-4 h-4 rounded text-sky-600 focus:ring-sky-400 border-sky-300">
                        <span><?php echo $opt; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['skills'])): ?>
                    <p class="text-xs text-rose-500 mt-1"><?php echo $errors['skills']; ?></p>
                <?php endif; ?>
            </div>

            <!-- รายการที่ 8: ประเภทบัตรสมาชิก (Radio) -->
            <div>
                <label class="block text-xs font-semibold text-sky-800 mb-1.5">8. ประเภทบัตรสมาชิก (รายปี) <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Standard -->
                    <label for="member-normal" class="relative flex flex-col justify-between p-3.5 border-2 border-sky-100 bg-white/65 rounded-2xl cursor-pointer hover:border-sky-300 hover:bg-white transition-all has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50/90 has-[:checked]:shadow-md">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-sky-600 bg-sky-100 px-2 py-0.5 rounded-md">Standard</span>
                            <input type="radio" name="member-type" id="member-normal" value="2000" required
                                <?php if ($member_type == "2000") echo "checked"; ?>
                                class="w-4 h-4 text-sky-500 focus:ring-sky-400">
                        </div>
                        <div>
                            <div class="text-sm font-bold text-sky-950">สมาชิกปกติ</div>
                            <div class="text-lg font-extrabold text-sky-600">2,000 <span class="text-xs font-normal text-sky-500">บาท/ปี</span></div>
                            <p class="text-[11px] text-sky-700/80 mt-1">• ลงสระว่ายน้ำได้ไม่จำกัดรอบ</p>
                        </div>
                    </label>

                    <!-- VIP -->
                    <label for="member-premium" class="relative flex flex-col justify-between p-3.5 border-2 border-sky-100 bg-white/65 rounded-2xl cursor-pointer hover:border-blue-300 hover:bg-white transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/90 has-[:checked]:shadow-md">
                        <div class="flex items-center justify-between mb-1">
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-100 px-2 py-0.5 rounded-md">
                                <svg class="w-3 h-3 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                VIP Club
                            </span>
                            <input type="radio" name="member-type" id="member-premium" value="10000"
                                <?php if ($member_type == "10000") echo "checked"; ?>
                                class="w-4 h-4 text-blue-600 focus:ring-blue-400">
                        </div>
                        <div>
                            <div class="text-sm font-bold text-sky-950">สมาชิกพรีเมียม</div>
                            <div class="text-lg font-extrabold text-blue-600">10,000 <span class="text-xs font-normal text-blue-500">บาท/ปี</span></div>
                            <p class="text-[11px] text-sky-700/80 mt-1">• ฟรีล็อกเกอร์ + ผ้าเช็ดตัว + ซาวน่า</p>
                        </div>
                    </label>
                </div>
                <?php if (isset($errors['member_type'])): ?>
                    <p class="text-xs text-rose-500 mt-1"><?php echo $errors['member_type']; ?></p>
                <?php endif; ?>
            </div>

            <button type="submit"
                class="w-full mt-2 bg-gradient-to-r from-sky-500 via-blue-600 to-cyan-500 hover:from-sky-600 hover:via-blue-700 hover:to-cyan-600 text-white font-semibold py-3.5 rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2">
                <span>ตรวจสอบข้อมูลทั้งหมด (8 รายการ)</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>
    </div>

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