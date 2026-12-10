```php
<?php
get_header();
?>

<style>
.error-404 {
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #eff8fa, #dff6f3);
    text-align: center;
    overflow: hidden;
}

.error-content {
    max-width: 700px;
    width: 100%;
}

.error-number {
    font-size: clamp(110px, 22vw, 210px);
    font-weight: 900;
    line-height: 1;
    margin: 0;
    background: linear-gradient(135deg, #087f9b, #08a69a, #079b83);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 15px 35px rgba(8, 127, 155, .12);
}

.error-title {
    color: #062f46;
    font-size: clamp(26px, 5vw, 40px);
    font-weight: 800;
    margin: 20px 0 12px;
}

.error-description {
    color: #718995;
    font-size: 17px;
    line-height: 1.8;
    margin-bottom: 30px;
}

.error-search {
    display: flex;
    max-width: 480px;
    margin: 0 auto 28px;
    background: #ffffff;
    padding: 7px;
    border-radius: 50px;
    box-shadow: 0 10px 35px rgba(4,55,75,.09);
    border: 1px solid #deebed;
}

.error-search input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    padding: 12px 18px;
    font-size: 15px;
    color: #193b49;
    background: transparent;
}

.error-search button {
    border: none;
    border-radius: 50px;
    padding: 12px 24px;
    background: #087f9b;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
    transition: all .35s ease;
}

.error-search button:hover {
    background: #073b50;
    transform: translateY(-2px);
}

.error-home-btn {
    display: inline-block;
    padding: 14px 32px;
    border-radius: 50px;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 700;
    background: linear-gradient(135deg, #087f9b, #08a69a);
    box-shadow: 0 10px 25px rgba(8,127,155,.22);
    transition: all .35s ease;
}

.error-home-btn:hover {
    background: linear-gradient(135deg, #073b50, #079b83);
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(4,55,75,.2);
}

.error-icon {
    font-size: 55px;
    margin-bottom: 10px;
    animation: float404 3s ease-in-out infinite;
}

@keyframes float404 {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-12px);
    }
}

@media(max-width: 576px) {
    .error-404 {
        min-height: 75vh;
        padding: 40px 15px;
    }

    .error-description {
        font-size: 15px;
    }

    .error-search button {
        padding: 12px 17px;
    }
}
</style>

<main class="error-404">
    <div class="error-content">

        <div class="error-icon">🌊</div>

        <h1 class="error-number">404</h1>

        <h2 class="error-title">
            Oops! Page Not Found
        </h2>

        <p class="error-description">
            Sorry! The page you are looking for might have been
            removed, had its name changed, or is temporarily unavailable.
        </p>

        <form class="error-search" role="search"
              method="get"
              action="<?php echo esc_url(home_url('/')); ?>">

            <input type="search"
                   name="s"
                   placeholder="Search something..."
                   aria-label="Search">

            <button type="submit">
                Search
            </button>

        </form>

        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="error-home-btn">
            ← Back To Home
        </a>

    </div>
</main>

<?php
get_footer();
?>
```