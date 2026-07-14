<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ทายเนื้อเพลง ALALA - UnivLiner</title>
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
            --primary-color: #6c5ce7;
            --secondary-color: #a29bfe;
            --success-color: #00b894;
            --danger-color: #d63031;
            --background-color: #f1f2f6;
            --text-color: #2d3436;
        }

        .game-container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 600px;
            text-align: center;
        }

        h1 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .progress-bar {
            background-color: #e0e0e0;
            border-radius: 10px;
            height: 10px;
            width: 100%;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .progress {
            background-color: var(--primary-color);
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
        }

        .question-box {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 5px solid var(--primary-color);
            border-radius: 4px;
            text-align: left;
        }

        .options-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .option-btn {
            background-color: #ffffff;
            border: 2px solid var(--secondary-color);
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }

        .option-btn:hover {
            background-color: var(--secondary-color);
            color: white;
        }

        .option-btn.correct {
            background-color: var(--success-color) !important;
            color: white;
            border-color: var(--success-color);
        }

        .option-btn.wrong {
            background-color: var(--danger-color) !important;
            color: white;
            border-color: var(--danger-color);
        }

        .hidden {
            display: none;
        }

        .result-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .score-display {
            font-size: 3rem;
            font-weight: bold;
            margin: 20px 0;
            color: var(--success-color);
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .share-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.2s;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .share-btn:hover {
            opacity: 0.9;
        }

        .fb { background-color: #1877F2; }
        .x { background-color: #000000; }
        .line { background-color: #06C755; }
        .restart { background-color: var(--primary-color); }
    </style>
</head>
<body>
    <?php include("../menuweb/navbar2.php") ?>
<br><br><br>
    <main class="main">
<div class="container">
        <br><br><center>

<div class="game-container">
    <!-- หน้าแรก/หน้าเล่นเกม -->
    <div id="game-screen">
        <h1 id="header-title">ทายเนื้อเพลง ALALA</h1>
        <h5 class="card-text">ทดสอบความเป็น Baby A ของคุณ! อ่านท่อนเนื้อเพลงแล้วทายมาว่าเป็นเพลงอะไร</h5>
        <div id="info-text" style="margin-bottom: 15px; font-weight: bold;">ข้อที่ <span id="current-question-num">1</span>/10</div>
        <div class="progress-bar">
            <div id="progress" class="progress"></div>
        </div>
        <div id="question" class="question-box">เนื้อเพลงกำลังโหลด...</div>
        <div id="options" class="options-container">
            <!-- ปุ่มตัวเลือกจะถูกใส่ตรงนี้ด้วย JS -->
        </div>
    </div>

    <!-- หน้าสรุปผลลัพธ์ -->
    <div id="result-screen" class="hidden">
        <div class="result-title">🎉 จบเกมแล้ว! 🎉</div>
        <p>คุณทำคะแนนทายเนื้อเพลงได้</p>
        <div id="final-score" class="score-display">0/10</div>
        <p id="evaluation-text">เก่งมาก!</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p>แชร์คะแนนของคุณให้เพื่อนๆ รู้!</p>
        
        <div class="share-buttons">
            <a id="share-fb" class="share-btn fb" target="_blank">แชร์ลง Facebook</a>
            <a id="share-x" class="share-btn x" target="_blank">แชร์ลง X</a>
            <a id="share-line" class="share-btn line" target="_blank">ส่งต่อทาง Line</a>
            <button onclick="restartGame()" class="share-btn restart">เล่นใหม่อีกครั้ง</button>
        </div>
    </div>
</div>
</center>
<script>
    // ข้อมูลคำถาม 10 ข้อ (ทายคำในช่องว่าง [...] หรือทายชื่อเพลง/ศิลปิน)
    const quizData = [
        {
            lyrics: "Ooh วิ่งตามความรักจนหมดศรัทธา คนที่ตามหา มีจริงใช่ไหม are you out there",
            options: ["ไม่ใช่เธอ (Position) ", "แวร์อิสความรัก (WRU?)", "เสียใจไม่เสียดาย (No Love)", "ทานโทษ (ไม่ใช่เพื่อนเล่น) (Bored Game)"],
            correct: 1
        },
        {
            lyrics: "Saying hello กับตัวเองคนเมื่อวาน คนที่เคยแพ้แต่ก็ยังไม่หยุดฝัน ขอบคุณอะนะที่อดทนจนเป็นฉัน",
            options: ["ALALA (To The Top)", "ไม่ใช่เธอ (Position)", "อินเธอเวิร์ต (Into You)", "เถียงเก่ง (Bad Mouth)"],
            correct: 0
        },
        {
            lyrics: "ง่วงเหรอไม่ให้นอน (do you wanna?) อ่อมไม่เอาไม่อ่อม (I don't get ah) เอิ่มไม่เบาไม่แผ่ว (I'ma get ya) Come on, the night is yet to come",
            options: ["ร้องไห้ดังๆ (Not A Chance)", "เถียงเก่ง (Bad Mouth)", "GO BANANAS (Dance ก่อนละกัน)", "เสียใจไม่เสียดาย (No Love)"],
            correct: 2
        },
        {
            lyrics: "Ayy-yo, what's up? ถามอยู่นั่นนะ bro ไม่อยากที่จะ text อยู่อย่างงี้ไม่โอ ก็ไม่ได้จะห้ามทำอย่างนี้นะ no คำที่เธอเอาแต่พูด เคยได้ยินหมดแล้วอ่ะ",
            options: ["เสียใจไม่เสียดาย (No Love)", "ทานโทษ (ไม่ใช่เพื่อนเล่น) (Bored Game)", "Sweet Lies", "ALALA (To The Top)"],
            correct: 1
        },
        {
            lyrics: "Baby A ฉันคอยมองเธออยู่ 24-7 เล่นกันไม่ต้องหยุด ขอแค่อีกนิดหนึ่งนิดเดียวอย่าเพิ่ง Give up",
            options: ["เถียงเก่ง (Bad Mouth)", "หยุดที่ U (AEIOU)", "แวร์อิสความรัก (WRU?)", "อินเธอเวิร์ต (Into You)"],
            correct: 1
        },
        {
            lyrics: "You think that you've got me, alright? เล่นแบบนี้คิดว่าฉันจะหวั่นไหว มาเลยคนเก่ง วันนี้ฉันจะปล่อยไหล?",
            options: ["Sweet Lies", "ทานโทษ (ไม่ใช่เพื่อนเล่น) (Bored Game)", "อินเธอเวิร์ต (Into You)", "เสียใจไม่เสียดาย (No Love)"],
            correct: 0
        },
        {
            lyrics: "Like to spend my time with me Can I be alone with you? กลัวโดนรำคาญเลยเก็บอาการไม่ค่อยแสดงออก จนมาเจอเธอนี่แหละมาทำลายกำแพง ให้ได้เป็นตัวฉันเอง",
            options: ["เจ็บนะ (Hurt Me)", "อินเธอเวิร์ต (Into You)", "ร้องไห้ดังๆ (Not A Chance)", "จับเธอสองมือ (Both Hands)"],
            correct: 1
        },
        {
            lyrics: "ที่เธอยิ้มมาก็รู้อยู่แล้วว่าเธอไม่เคยคิดอะไร ทรมานนะใจ จะต้องทนอีกนานแค่ไหน",
            options: ["เจ็บนะ (Hurt Me)", "ไม่ใช่เธอ (Position)", "เสียใจไม่เสียดาย (No Love)", "เถียงเก่ง (Bad Mouth)"],
            correct: 0
        },
        {
            lyrics: "โทษนะถ้าไม่ถูกใจ อย่าคิดว่าฉันจะทำตัวเชื่องเหมือนใคร ได้นะถ้าเธออยากไป ทำไมต้องพูดซ้ำๆ ก็แค่หายไป",
            options: ["ALALA (To The Top)", "GO BANANAS (Dance ก่อนละกัน)", "ร้องไห้ดังๆ (Not A Chance)", "เสียใจไม่เสียดาย (No Love)"],
            correct: 2
        },
        {
            lyrics: "ความรักครั้งสุดท้าย ที่ยกให้เธอไป เธอลืมมันง่ายๆ เหมือนไม่เคยคิดจำ ย้อนไปฉันคนเดียว ที่คิดไปเองแบบนั้น",
            options: ["หยุดที่ U (AEIOU)", "เจ็บนะ (Hurt Me)", "จับเธอสองมือ (Both Hands)", "ไม่ใช่เธอ (Position)"],
            correct: 2
        },
    ];

    let currentQuestionIndex = 0;
    let score = 0;
    let isAnswered = false;

    const gameScreen = document.getElementById('game-screen');
    const resultScreen = document.getElementById('result-screen');
    const questionElement = document.getElementById('question');
    const optionsContainer = document.getElementById('options');
    const currentQuestionNumNum = document.getElementById('current-question-num');
    const progressBar = document.getElementById('progress');
    const finalScoreElement = document.getElementById('final-score');
    const evaluationText = document.getElementById('evaluation-text');

    function startGame() {
        currentQuestionIndex = 0;
        score = 0;
        gameScreen.classList.remove('hidden');
        resultScreen.classList.add('hidden');
        showQuestion();
    }

    function showQuestion() {
        isAnswered = false;
        const currentQuestion = quizData[currentQuestionIndex];
        
        // อัปเดต UI ข้อและ Progress Bar
        currentQuestionNumNum.innerText = currentQuestionIndex + 1;
        progressBar.style.width = `${((currentQuestionIndex) / quizData.length) * 100}%`;
        
        questionElement.innerText = currentQuestion.lyrics;
        optionsContainer.innerHTML = '';

        // แสดงตัวเลือก 4 ข้อ
        currentQuestion.options.forEach((option, index) => {
            const button = document.createElement('button');
            button.innerText = option;
            button.classList.add('option-btn');
            button.addEventListener('click', () => selectOption(index, button));
            optionsContainer.appendChild(button);
        });
    }

    function selectOption(selectedIndex, selectedButton) {
        if (isAnswered) return; // ล็อกไม่ให้กดซ้ำ
        isAnswered = true;

        const currentQuestion = quizData[currentQuestionIndex];
        const allButtons = optionsContainer.querySelectorAll('.option-btn');

        if (selectedIndex === currentQuestion.correct) {
            selectedButton.classList.add('correct');
            score++;
        } else {
            selectedButton.classList.add('wrong');
            // แสดงคำตอบที่ถูกให้ดูด้วย
            allButtons[currentQuestion.correct].classList.add('correct');
        }

        // อัปเดต Progress Bar ให้เต็มข้อนั้นๆ
        progressBar.style.width = `${((currentQuestionIndex + 1) / quizData.length) * 100}%`;

        // รอ 1.5 วินาทีแล้วเปลี่ยนข้อถัดไปหรือจบเกม
        setTimeout(() => {
            currentQuestionIndex++;
            if (currentQuestionIndex < quizData.length) {
                showQuestion();
            } else {
                showResult();
            }
        }, 1500);
    }

    function showResult() {
        gameScreen.classList.add('hidden');
        resultScreen.classList.remove('hidden');
        finalScoreElement.innerText = `${score}/${quizData.length}`;

        // ประเมินผล
        if (score === 10) {
            evaluationText.innerText = "👑 คุณคือ Baby A ตัวจริง! รู้ลึกรู้จริงทุกเพลง!";
        } else if (score >= 7) {
            evaluationText.innerText = "🎤 เก่งมาก! คุณเป็น Baby A ตัวยงเลยนะเนี่ย";
        } else if (score >= 5) {
            evaluationText.innerText = "🎵 Baby A มือใหม่สินะ ฟังเพลงเพิ่มอีกนิดน้า";
        } else {
            evaluationText.innerText = "📻 อ๊ะ.. เปิดเพลง ALALA ฟังบ่อยๆ แล้วมาลองใหม่นะ!";
        }

        // อัปเดตลิงก์ปุ่มแชร์
        setupShareButtons();
    }

    function setupShareButtons() {
        const shareText = encodeURIComponent(`ฉันได้คะแนน ${score}/${quizData.length} คะแนน จาก "เกมทายเนื้อเพลงสุดฮิต 10 ข้อ" คุณล่ะจะแน่สักแค่ไหน? มาลองเล่นกันเลย!`);
        const shareUrl = encodeURIComponent(window.location.href);

        // Facebook Share (ส่งลิงก์เพื่อให้ระบบดึงข้อมูล หรือใช้แชร์ผ่าน URL)
        document.getElementById('share-fb').href = `https://www.facebook.com/sharer/sharer.php?u=${shareUrl}&quote=${shareText}`;
        
        // X (Twitter) Share
        document.getElementById('share-x').href = `https://twitter.com/intent/tweet?text=${shareText}&url=${shareUrl}`;
        
        // Line Share
        document.getElementById('share-line').href = `https://social-plugins.line.me/lineit/share?url=${shareUrl}&text=${shareText}`;
    }

    function restartGame() {
        startGame();
    }

    // เริ่มเกมครั้งแรกเมื่อโหลดหน้าเว็บ
    window.onload = startGame;
</script>

        
        <br><br>
</div></main>




<?php include("../menuweb/footer.php") ?>
 
<script src="../main.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>