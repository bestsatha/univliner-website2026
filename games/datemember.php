<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คุณเหมาะจะไปเดตกับใครใน UnivLiner? - UnivLiner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Favicons -->
    <link href="../menuweb/icon.png" rel="icon">
    <link href="menuweb/icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Athiti:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nixie+One&family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<style>
        :root {
            --primary-color: #ff6b81;
            --secondary-color: #f7d7da;
            --text-color: #2f3542;
            --bg-color: #f1f2f6;
        }

        .quiz-container {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 600px;
            text-align: center;
        }

        h1 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 24px;
        }

        .progress-bar {
            height: 8px;
            background-color: var(--secondary-color);
            border-radius: 4px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background-color: var(--primary-color);
            width: 0%;
            transition: width 0.3s ease;
        }

        .question {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 25px;
            min-height: 60px;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .option-btn {
            background-color: #ffffff;
            border: 2px solid var(--secondary-color);
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }

        .option-btn:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .result-screen {
            display: none;
        }

        .result-title {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .result-name {
            font-size: 32px;
            color: var(--primary-color);
            font-weight: bold;
            margin-bottom: 20px;
            animation: popIn 0.5s ease;
        }

        .result-desc {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #57606f;
        }

        .restart-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
        }

        .restart-btn:hover {
            background-color: #ff4757;
        }

        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <?php include("../menuweb/navbar2.php") ?>
<br><br><br>
    <main class="main">
        <br>
                <center>
                    <!-- <h2 style="color:#ff8c92; font-weight:500;">Games</h2>
                <h4 style="color:#ff8c92; font-weight:500;">ตะลุยระบบขนส่งเมืองกาฬสินธุ์!</h4>
                 <h5>👇 เลือกเกมส์ที่ต้องการเล่นได้เลยวายรุ่น!</h5> -->
<div class="quiz-container">
    <!-- หน้าคำถาม -->
    <div id="quiz-screen">
        <h1 id="quiz-title">คุณเหมาะจะไปเดตกับใครใน UnivLiner ?</h1>
        <p class="card-text">วาเลนไทน์นี้ เราชวนชาวมอมาทำควิซออกเดตกับสาวๆ UnivLiner เพราะเธอเป็นแฟนฉันแล้วรู้ตัวบ้างไหม แล้วเมื่อไหร่หนอฉันจะได้เป็นแฟนของเธอ? ❤️</p>
        <img src="<?=$baseURL4?>/image/png/wallpaper010569.png" class="card-img-top" alt="...">
        <div class="progress-bar">
            <div class="progress" id="progress"></div>
        </div>
        <div class="question" id="question-text">ข้อความคำถามจะขึ้นตรงนี้</div>
        <div class="options" id="options-container">
            <!-- ปุ่มตัวเลือกจะถูกสร้างด้วย JS -->
        </div>
    </div>

    <!-- หน้าผลลัพธ์ -->
    <div id="result-screen" class="result-screen">
        <h1>ผลลัพธ์ของคุณ!</h1>
        <div class="result-title">เมมเบอร์ที่คุณได้ไปเดทด้วยคือ...</div>
        <div class="result-name" id="result-name">ชื่อเมมเบอร์</div>
        <img id="result-img" src="" alt="Member Image" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; margin-bottom: 200px; margin: 0 auto 20px auto; display: block; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <div class="result-desc" id="result-desc">คำอธิบายสไตล์การเดท</div>
        <button class="restart-btn" onclick="restartQuiz()">เล่นอีกครั้ง</button>
    </div>
    </center><br>
</div></main>

<?php include("../menuweb/footer.php") ?>
 <script>
    // 1. ข้อมูลคำถาม 7 ข้อ (แต่ละตัวเลือกจะบวกคะแนนให้เมมเบอร์ที่กำหนด)
    const questions = [
        {
            question: "1. ประโยคที่คุณใช้จีบคนที่ชอบในวันวาเลนไทน์",
            options: [
                { text: "โคตรน่ารักเลยอะแก!", member: "เกรซ" },
                { text: "ผมยาวแค่ไหนก็มัดใจคุณไม่ได้", member: "คริส" },
                { text: "เป็นเมะเปล่าเนี่ยดูออกนะ", member: "มินนี่" },
                { text: "ยอมรับว่าเป็นคนคิดมาก แต่ก็ไม่เท่าคิดถึงคุณ", member: "ไอซ์" },
                { text: "ที่บ้านมีแก้วกี่ใบอะ ว่าจะเทใจให้เธอหมดเลยยย", member: "อิม" },
                { text: "ฉลามนั้นชอบงับคุณ ส่วนผมนั้นชอบคุณงับ", member: "เมจิ" },
                { text: "ถึงใครไม่แคร์ แต่ให้รู้ว่าเอแคลร์", member: "อุ๋มอิ๋ม" }
            ]
        },
        {
            question: "2. นิยามความรักของคุณ",
            options: [
                { text: "เจอคนที่ถูกใจรีบคว้าไว้ก่อนจะสาย", member: "คริส" },
                { text: "เข้าใจทุกอย่างที่เป็นตัวตนของเรา", member: "เมจิ" },
                { text: "เป็นความสุข โดยเฉพาะเวลาที่เห็นเขาหรือเธอมีความสุข", member: "ไอซ์" },
                { text: "ถึงเวลาที่ใช่เขาจะมาหาเราเอง", member: "มินนี่" },
                { text: "เป็นส่วนช่วยเติมเต็ม ถ้ามีเขาแล้วเราควรต้องมีความสุขกว่าเดิม", member: "เกรซ" },
                { text: "เป็นเซฟโซน คนที่เป็นตัวของตัวเองด้วยได้เสมอ", member: "อุ๋มอิ๋ม" },
                { text: "จริงใจต่อกันและกันไม่มีอะไรปิดบัง", member: "อิม" }
            ]
        },
        {
            question: "3. เดทในฝันของคุณ",
            options: [
                { text: "ไปช้อปปิ้งของลดราคากระหน่ำซัมเมอร์เซล", member: "เมจิ" },
                { text: "ไปกินอาหารร้านอร่อยชื่อดัง ระดับมิชลินสตาร์", member: "อิม" },
                { text: "ไปวิ่งมาราธอนด้วยกัน ต่อด้วยเข้าฟิตเนสปั้นกล้าม", member: "คริส" },
                { text: "ไปสถานที่ท่องเทียวใหม่ๆ แนวแอดเวนเจอร์", member: "มินนี่" },
                { text: "เที่ยวสวนสนุก กุมมือกันบนโรลเลอร์โคสเตอร์สุดหวาดเสียว", member: "เกรซ" },
                { text: "ไปทำขนมด้วยกัน เพราะชอบการทำกิจกรรมร่วมกัน", member: "ไอซ์" },
                { text: "ไปดูคอนเสิร์ตด้วยกัน หรือไม่ก็ไปทัวร์คอนเสิร์ตด้วยกัน", member: "อุ๋มอิ๋ม" }
            ]
        },
        {
            question: "4. ประสบการณ์คลั่งรักที่ใกล้เคียงกับคุณมากที่สุด",
            options: [
                { text: "ถ้าชอบมากๆ จะสามารถนั่งดูคลิปวิดีโอเขาได้เป็นชั่วโมงๆ แม้ไม่เคยเจอตัวแต่หัวใจยังหนักแน่น", member: "เกรซ" },
                { text: "ยอมใจเย็นเมื่ออีกฝ่ายอารมณ์กำลังเสีย เพื่อไม่ให้เกิดปัญหาใหญ่", member: "คริส" },
                { text: "อยากใช้เวลาอยู่กับเขาให้มากที่สุด ถึงจะไม่ได้อยู่ด้วยกันก็จะโทรคุยกันตลอด", member: "มินนี่" },
                { text: "ทำตัวเองให้ดูดีเพื่อให้เขาประทับใจเมื่อแรกเห็น", member: "เมจิ" },
                { text: "ยอมฝืนทำอะไรที่ไม่ชอบ เช่นถ้าเขาชอบ 'พาวเวอร์เรนเจอร์' เราก็จะหัดแปลงร่างเพื่อเธอ", member: "ไอซ์" },
                { text: "ชอบศิลปินแบบไปดูคอนฯ ทุกคอน ทุ่มเทไปรับไปส่งที่สนามบิน", member: "อุ๋มอิ๋ม" },
                { text: "วางแผนอนาคตร่วมกันทั้งที่เพิ่งเริ่มคุยหรือคบกัน", member: "อิม" }
            ]
        },
        {
            question: "5. อยากมีแฟนทำอาชีพอะไร",
            options: [
                { text: "Life Guard", member: "อิม" },
                { text: "อาจารย์", member: "มินนี่" },
                { text: "ตัวร้ายในซิตคอมคอเมดี้", member: "ไอซ์" },
                { text: "โค้ชสอนนักกีฬา", member: "คริส" },
                { text: "นางแบบ", member: "เมจิ" },
                { text: "ผู้ประกาศข่าว", member: "เกรซ" },
                { text: "นักแสดงสยองขวัญ", member: "อุ๋มอิ๋ม" }
            ]
        },
        {
            question: "6. ถ้าเลือกได้ อยากกินเค้กรสอะไร",
            options: [
                { text: "Lemon Cake", member: "อิม" },
                { text: "Strawberry Shortcake", member: "คริส" },
                { text: "Red Velvet Cake", member: "เมจิ" },
                { text: "Chocolate Cake", member: "อุ๋มอิ๋ม" },
                { text: "Cheese Cake", member: "มินนี่" },
                { text: "Crepe Cake", member: "เกรซ" },
                { text: "Butter Cake", member: "ไอซ์" }
            ]
        },
        {
            question: "7. อยากได้ยินพวกเธอพูดอะไรให้ฟัง",
            options: [
                { text: "เดี๋ยวเจอกันนะแก", member: "เกรซ" },
                { text: "ดูแลสุขภาพบ้างนะ", member: "คริส" },
                { text: "อยากอยู่กับเธอทั้งวันเลย", member: "เมจิ" },
                { text: "หยุดที่ I ได้ป่าวววว", member: "อิม" },
                { text: "รักนะจ๊ะ", member: "ไอซ์" },
                { text: "ชาวมอน่ารักมากไม่รับความเห็นต่าง!”", member: "อุ๋มอิ๋ม" },
                { text: "รักนะคะคนดีของหนุ", member: "มินนี่" }
            ]
        }
    ];

    // 2. ข้อมูลผลลัพธ์ เมมเบอร์ 7 คน
    const membersData = {
        "อิม": {
            img: "<?=$baseURL4?>/image/png/742953947_18089552516631745_1439227226911800295_n.png",
            desc: "คุณจะได้ไปเดตกับ 'อิม' เมนแดนซ์สุดซนแห่ง UnivLiner ที่มีเดตในฝันเป็นการไปกินอาหารร้านอร่อยชื่อดัง ระดับมิชลินสตาร์ ความรักของอิมคือวางแผนอนาคตร่วมกันทั้งที่เพิ่งเริ่มคุยหรือคบกัน พร้อมสู้และลุยไปด้วยกันไม่ห่วงสวย เพราะความฝันของเธอคือการเป็น Life Guard ที่ได้ช่วยเหลือผู้อื่น และเธออยากให้คุณรู้ว่า 'ที่บ้านมีแก้วกี่ใบอะ ว่าจะเทใจให้เธอหมดเลยยย'"
        },
        "คริส": {
            img: "<?=$baseURL4?>/image/png/742268008_18089552714631745_558244465180079315_n.png",
            desc: "คุณจะได้ไปเดตกับ 'คริส' หัวหน้าสายเดินรถ เฮลตี้เกิร์ลแห่ง UnivLiner ที่มีเดตในฝันเป็นการไปวิ่งมาราธอนด้วยกัน ต่อด้วยเข้าฟิตเนสปั้นกล้าม ความรักของคริสคือยอมใจเย็นเมื่ออีกฝ่ายอารมณ์กำลังเสีย เพื่อไม่ให้เกิดปัญหาใหญ่ ความฝันของเธอคือโค้ชสอนนักกีฬา ด้วยความที่เธอออกกำลังกายหนักมากๆ เพื่อให้สมกับตำแหน่งหัวหน้าสาย และเธออยากให้คุณรู้ว่า 'ผมยาวแค่ไหนก็มัดใจคุณไม่ได้'"
        },
        "เมจิ": {
            img: "<?=$baseURL4?>/image/png/736498043_18089553095631745_2199849165045634397_n.png",
            desc: "คุณจะได้ไปเดตกับ 'เมจิ' ตัวแม่ด้านช้อปปิ้ง แฟชั่นนิสต้าแห่ง UnivLiner ที่มีเดตในฝันเป็นการไปช้อปปิ้งของลดราคากระหน่ำซัมเมอร์เซล ที่ไหนมีของลดราคาหรือของใหม่ เธอรู้หมดเลย ความรักของเมจิคือทำตัวเองให้ดูดีเพื่อให้เขาประทับใจเมื่อแรกเห็น  ความฝันของเธอคือนางแบบ ที่จะแสดงความดูดีมีภูมิฐานในแบบของตัวเอง และเธออยากให้คุณรู้ว่า 'ฉลามนั้นชอบงับคุณ ส่วนผมนั้นชอบคุณงับ'"
        },
        "มินนี่": {
            img: "<?=$baseURL4?>/image/png/741705402_18089552759631745_5777469488228199461_n.png",
            desc: "คุณจะได้ไปเดตกับ 'มินนี่' สาวหวานแห่ง UnivLiner ที่มีเดตในฝันเป็นการไปสถานที่ท่องเทียวใหม่ๆ แนวแอดเวนเจอร์ ความรักของมินนี่คือ อยากใช้เวลาอยู่กับเขาให้มากที่สุด ถึงจะไม่ได้อยู่ด้วยกันก็จะโทรคุยกันตลอด เพราะความฝันของเธอคืออาจารย์ ด้วยความเก่งด้านภาษาที่หลาหลายของเธอ ที่อยากให้คนอื่นเข้าใจได้ คุณอาจจะไม่ใช่ชายแท้ก็ได้ และเธออยากให้คุณรู้ว่า 'เป็นเมะเปล่าเนี่ยดูออกนะ'"
        },
        "ไอซ์": {
            img: "<?=$baseURL4?>/image/png/profile_ice.png",
            desc: "คุณจะได้ไปเดตกับ 'ไอซ์' วิชวลแมวเหมียวแห่ง UnivLiner ที่มีเดตในฝันเป็นการชวนไปเรียนทำขนมเพรทเซลด้วยกัน ความรักของไอซ์คือการเห็นอีกฝ่ายมีความสุข เท่านี้ก็ทำให้หัวใจของเธอพองโต แต่ขออย่างเดียวอย่าทำให้เธอโกรธ เพราะความฝันของเธอคือการรับบท 'ตัวร้าย!' (ในซิตคอมตลก..) และเธออยากให้คุณรู้ว่า 'ยอมรับว่าไอซ์เป็นคนคิดมาก แต่ก็ไม่เท่าคิดถึงคุณ!'"
        },
        "เกรซ": {
            img: "<?=$baseURL4?>/image/png/505468560_18072412318938472_1485418640897297057_n.png",
            desc: "คุณจะได้ไปเดตกับ 'เกรซ' สาวร่างเล็กแสนแซ่บแห่ง UnivLiner ที่มีเดตในฝันเป็นการจูงมือกันไปเล่นโรลเลอร์โคลสเตอร์ที่สูงที่สุดในสวนสนุก! สิ่งสำคัญที่สุดในความรักของเกรซคือความสัมพันธ์ที่มีแต่ความสุข เพราะเธอมองว่าถ้ามีความรักแล้วไม่มีแฮปปี้ เธอยอมไม่มีดีกว่า แต่เธอพร้อมประกาศให้โลกรู้ถึงความรักของเราเพราะเธอมีความฝันเป็น 'ผู้ประกาศข่าว' ในวันแห่งความรักนี้ เกรซอยากบอกให้คุณรู้ว่า 'โคตรน่ารักเลยอะแก!'"
        },
        "อุ๋มอิ๋ม": {
            img: "<?=$baseURL4?>/image/png/505372349_18072320368938472_9094564001529729400_n.png",
            desc: "คุณจะได้ไปเดตกับ 'อุ๋มอิ๋ม' สาวสุดเท่ที่เต็มเปี่ยมไปด้วยแพชชันแห่ง UnivLiner ที่มีเดตในฝันเป็นการไปดูคอนเสิร์ตและเก็บเกี่ยวช่วงเวลาที่มีความหมายไปด้วยกัน ความรักของอุ๋มอิ๋มเต็มไปด้วยความทุ่มเท เพราะเธอสามารถมองข้ามสิ่งที่ไม่ชอบในตัวคุณได้ กิจกรรมที่เธออาจขอให้ทำคือดูหนังสยองขวัญ เพราะการเล่นเป็น 'ผี' คือความฝันของคนขี้กลัวอย่างเธอ และเธออยากให้คุณรู้ว่า 'ถึงใครไม่แคร์ แต่เอแคลร์นะจ๊ะ!"
        }
    };

    let currentQuestionIndex = 0;
    // ออบเจกต์สำหรับเก็บคะแนนของแต่ละเมมเบอร์
    let scores = { "อิม": 0, "คริส": 0, "เมจิ": 0, "มินนี่": 0, "ไอซ์": 0, "เกรซ": 0, "อุ๋มอิ๋ม": 0 };

    // เริ่มต้นแสดงคำถามแรก
    function showQuestion() {
        const currentQuestion = questions[currentQuestionIndex];
        
        // อัปเดต Progress Bar
        const progressPercent = (currentQuestionIndex / questions.length) * 100;
        document.getElementById('progress').style.width = `${progressPercent}%`;

        // ใส่ข้อความคำถาม
        document.getElementById('question-text').innerText = currentQuestion.question;

        // ใส่ตัวเลือก (สลับลำดับแบบสุ่มเพื่อให้เกมสนุกขึ้นได้ - ในที่นี้เรียงตามโจทย์)
        const optionsContainer = document.getElementById('options-container');
        optionsContainer.innerHTML = '';

        currentQuestion.options.forEach(option => {
            const button = document.createElement('button');
            button.className = 'option-btn';
            button.innerText = option.text;
            button.onclick = () => selectOption(option.member);
            optionsContainer.appendChild(button);
        });
    }

    // เมื่อกดเลือกคำตอบ
    function selectOption(member) {
        // บวกคะแนนให้เมมเบอร์ที่เลือก
        scores[member]++;
        
        currentQuestionIndex++;

        if (currentQuestionIndex < questions.length) {
            showQuestion();
        } else {
            showResult();
        }
    }

    // ประมวลผลและแสดงผลลัพธ์
    function showResult() {
        document.getElementById('quiz-screen').style.display = 'none';
        document.getElementById('result-screen').style.display = 'block';

        // หาเมมเบอร์ที่มีคะแนนมากที่สุด
        let maxScore = -1;
        let finalMember = "";

        for (const member in scores) {
            if (scores[member] > maxScore) {
                maxScore = scores[member];
                finalMember = member;
            }
        }

        // แสดงผลบนหน้าจอ
        document.getElementById('result-name').innerText = finalMember;
        document.getElementById('result-desc').innerText = membersData[finalMember].desc;
        // บรรทัดที่ต้องเพิ่ม: สั่งให้เปลี่ยนรูปภาพตามเมมเบอร์ที่ได้
        document.getElementById('result-img').src = membersData[finalMember].img;
    }

    // เริ่มเกมใหม่
    function restartQuiz() {
        currentQuestionIndex = 0;
        scores = { "อิม": 0, "คริส": 0, "เมจิ": 0, "มินนี่": 0, "ไอซ์": 0, "เกรซ": 0, "อุ๋มอิ๋ม": 0 };
        document.getElementById('quiz-screen').style.display = 'block';
        document.getElementById('result-screen').style.display = 'none';
        showQuestion();
    }

    // รันฟังก์ชันครั้งแรกเมื่อโหลดหน้าเว็บ
    showQuestion();
</script>
<script src="../main.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>