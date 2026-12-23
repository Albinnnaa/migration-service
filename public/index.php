<?php
// public/index.php
require_once __DIR__ . '/../includes/header.php';

$news = $conn->query('SELECT * FROM news ORDER BY created_at DESC LIMIT 5');
$slides = [];
while ($row = $news->fetch_assoc()) {
    $slides[] = $row;
}
?>

<div class="breadcrumbs">Главная</div>

<h1 style="text-align:center;">Электронная запись на приём</h1>
<p style="text-align:center; color:#9ca3af; margin-bottom:8px;">
    Отделение по работе с гражданами РФ ОВМ МУ МВД России «Люберецкое»
</p>
<p style="text-align:center; color:#9ca3af; margin-bottom:20px;">
    Адрес: 140002, Московская область, г. Люберцы, ул. Парковая, д. 3
</p>

<?php if (isLoggedIn()): ?>
    <p style="text-align:center; margin: 20px 0;">
        <a class="btn btn-blue" href="/migration-service/public/booking.php">Записаться на приём</a>
    </p>
<?php else: ?>
    <p style="text-align:center; margin: 20px 0;">
        <a class="btn btn-blue" href="/migration-service/public/login.php">Войти и записаться</a>
    </p>
<?php endif; ?>

<section class="slider" id="newsSlider">
    <h2 style="text-align:center; margin-bottom:12px;">Новости и памятки</h2>

    <?php if (count($slides) > 0): ?>
        <div class="slider-viewport">
            <div class="slider-track" id="sliderTrack">
                <?php foreach ($slides as $slide): ?>
                    <article class="slide-item">
                        <h3><?= e($slide['title']) ?></h3>
                        <p><?= e($slide['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="slider-controls">
            <button type="button" class="slider-btn" id="prevSlide" aria-label="Назад">◀</button>
            <div class="slider-dots" id="sliderDots"></div>
            <button type="button" class="slider-btn" id="nextSlide" aria-label="Вперёд">▶</button>
        </div>
    <?php else: ?>
        <p>Новостей пока нет.</p>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('sliderTrack');
    if (!track) return;

    const slides = track.querySelectorAll('.slide-item');
    const total = slides.length;
    if (total === 0) return;

    const dotsContainer = document.getElementById('sliderDots');
    let current = 0;
    let timer = null;

    // Создаём точки
    for (let i = 0; i < total; i++) {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
        dot.addEventListener('click', () => goTo(i));
        dotsContainer.appendChild(dot);
    }
    const dots = dotsContainer.querySelectorAll('.slider-dot');

    function goTo(index) {
        if (index < 0) index = total - 1;
        if (index >= total) index = 0;
        current = index;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    document.getElementById('nextSlide').addEventListener('click', () => {
        next();
        restartTimer();
    });
    document.getElementById('prevSlide').addEventListener('click', () => {
        prev();
        restartTimer();
    });

    function startTimer() {
        timer = setInterval(next, 4000); // автопрокрутка каждые 4 сек
    }
    function restartTimer() {
        clearInterval(timer);
        startTimer();
    }

    startTimer();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>