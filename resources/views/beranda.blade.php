<!doctype html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Twitter — Ruang percakapan</title>
        <style>
            :root {
                --blue: #1d9bf0;
                --text: #0f1419;
                --muted: #536471;
                --line: #eff3f4;
                --soft: #f7f9f9;
                --white: #fff;
                --green: #00ba7c;
            }
            * {
                box-sizing: border-box;
            }
            body {
                margin: 0;
                font-family:
                    Inter,
                    ui-sans-serif,
                    system-ui,
                    -apple-system,
                    BlinkMacSystemFont,
                    "Segoe UI",
                    sans-serif;
                color: var(--text);
                background: var(--white);
            }
            button,
            input,
            textarea {
                font: inherit;
            }
            button {
                cursor: pointer;
                border: 0;
            }
            .app {
                display: flex;
                min-height: 100vh;
                max-width: 1400px;
                margin: auto;
            }
            .sidebar {
                width: 270px;
                padding: 18px 24px;
                border-right: 1px solid var(--line);
                display: flex;
                flex-direction: column;
                position: sticky;
                top: 0;
                height: 100vh;
            }
            .logo {
                color: var(--blue);
                font-size: 30px;
                font-weight: 900;
                margin: 0 0 26px 12px;
            }
            .logo span {
                font-size: 25px;
            }
            .nav {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }
            .nav button {
                display: flex;
                align-items: center;
                gap: 19px;
                padding: 13px 14px;
                border-radius: 30px;
                background: transparent;
                color: var(--text);
                font-size: 18px;
                text-align: left;
            }
            .nav button:hover,
            .nav button.active {
                background: #e8f5fd;
                color: var(--blue);
                font-weight: 700;
            }
            .icon {
                font-size: 23px;
                width: 24px;
                text-align: center;
            }
            .tweet-btn {
                background: var(--blue);
                color: white;
                font-weight: 700;
                border-radius: 28px;
                padding: 14px;
                margin: 22px 0;
                font-size: 16px;
            }
            .profile {
                margin-top: auto;
                display: flex;=
                align-items: center;
                gap: 10px;
                padding: 10px;
                border-radius: 35px;
            }
            .profile:hover {
                background: var(--soft);
            }
            .avatar {
                width: 42px;
                height: 42px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: white;
                font-weight: 800;
                background: linear-gradient(135deg, #ff7a59, #e91e63);
                flex: none;
            }
            .profile b {
                font-size: 14px;
            }
            .profile small {
                color: var(--muted);
            }
            .more {
                margin-left: auto;
                color: var(--muted);
            }
            main {
                width: 600px;
                border-right: 1px solid var(--line);
                min-height: 100vh;
            }
            .page {
                display: none;
            }
            .page.active {
                display: block;
            }
            .topbar {
                height: 64px;
                border-bottom: 1px solid var(--line);
                padding: 15px 20px;
                display: flex;
                align-items: center;
                position: sticky;
                top: 0;
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(10px);
                z-index: 2;
            }
            .topbar h2 {
                font-size: 20px;
                margin: 0;
            }
            .back {
                display: none;
            }
            .composer {
                display: flex;
                gap: 12px;
                padding: 18px 20px;
                border-bottom: 1px solid var(--line);
            }
            .composer-area {
                flex: 1;
            }
            .composer textarea {
                width: 100%;
                border: 0;
                outline: 0;
                resize: none;
                font-size: 19px;
                min-height: 58px;
            }
            .composer-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .tools {
                color: var(--blue);
                font-size: 18px;
                letter-spacing: 8px;
            }
            .small-btn {
                background: var(--blue);
                color: white;
                border-radius: 20px;
                padding: 8px 18px;
                font-weight: 700;
            }
            .tweet {
                display: flex;
                gap: 12px;
                padding: 17px 20px;
                border-bottom: 1px solid var(--line);
                transition: 0.2s;
            }
            .tweet:hover {
                background: #fafafa;
            }
            .tweet-body {
                flex: 1;
                min-width: 0;
            }
            .tweet-head {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .tweet-head b {
                font-size: 15px;
            }
            .handle,
            .time {
                color: var(--muted);
                font-size: 14px;
            }
            .tweet p {
                margin: 5px 0 12px;
                line-height: 1.45;
                font-size: 15px;
            }
            .tweet-actions {
                display: flex;
                justify-content: space-between;
                color: var(--muted);
                max-width: 470px;
            }
            .action {
                background: none;
                color: inherit;
                padding: 2px 8px;
            }
            .action:hover {
                color: var(--blue);
            }
            .verified {
                color: var(--blue);
                font-size: 13px;
            }
            .cover {
                height: 175px;
                background: linear-gradient(
                    115deg,
                    #81d6f8,
                    #1d9bf0 55%,
                    #7856ff
                );
            }
            .contact-header {
                padding: 18px 20px;
                border-bottom: 1px solid var(--line);
            }
            .search {
                display: flex;
                align-items: center;
                gap: 10px;
                background: var(--soft);
                border-radius: 25px;
                padding: 11px 16px;
                color: var(--muted);
            }
            .search input {
                border: 0;
                background: transparent;
                outline: 0;
                width: 100%;
            }
            .contact {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 16px 20px;
                border-bottom: 1px solid var(--line);
            }
            .contact-info {
                flex: 1;
            }
            .contact-info b {
                font-size: 15px;
            }
            .contact-info p {
                margin: 2px 0;
                color: var(--muted);
                font-size: 14px;
            }
            .follow {
                border: 1px solid var(--text);
                background: white;
                border-radius: 20px;
                padding: 7px 16px;
                font-weight: 700;
            }
            .follow.following {
                color: var(--blue);
                border-color: #b9dff5;
                background: #e8f5fd;
            }
            .chat-layout {
                display: flex;
                height: calc(100vh - 64px);
            }
            .chat-list {
                width: 180px;
                border-right: 1px solid var(--line);
                overflow: auto;
            }
            .chat-preview {
                padding: 14px 10px;
                border-bottom: 1px solid var(--line);
                cursor: pointer;
            }
            .chat-preview.active {
                background: #e8f5fd;
            }
            .chat-preview .avatar {
                width: 34px;
                height: 34px;
                display: inline-grid;
                vertical-align: middle;
                margin-right: 5px;
                font-size: 12px;
            }
            .chat-preview b {
                font-size: 12px;
            }
            .chat-preview p {
                font-size: 12px;
                color: var(--muted);
                margin: 7px 0 0;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .chat-window {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-width: 0;
            }
            .chat-title {
                padding: 12px 16px;
                border-bottom: 1px solid var(--line);
            }
            .chat-title b {
                display: block;
            }
            .chat-title small {
                color: var(--muted);
            }
            .messages {
                flex: 1;
                padding: 20px 14px;
                overflow: auto;
                background: #fff;
            }
            .bubble {
                max-width: 80%;
                padding: 10px 13px;
                border-radius: 18px;
                margin: 8px 0;
                font-size: 14px;
                line-height: 1.4;
                background: var(--soft);
            }
            .bubble.me {
                margin-left: auto;
                background: var(--blue);
                color: white;
                border-bottom-right-radius: 4px;
            }
            .bubble:not(.me) {
                border-bottom-left-radius: 4px;
            }
            .chat-form {
                display: flex;
                gap: 8px;
                padding: 12px;
                border-top: 1px solid var(--line);
            }
            .chat-form input {
                flex: 1;
                border: 0;
                background: var(--soft);
                border-radius: 22px;
                padding: 10px 15px;
                outline: 0;
            }
            .send {
                background: var(--blue);
                color: white;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                font-weight: 700;
            }
            aside {
                width: 330px;
                padding: 16px 24px;
            }
            .sidebox {
                background: var(--soft);
                border-radius: 18px;
                padding: 16px;
                margin-bottom: 18px;
            }
            .sidebox h3 {
                margin: 0 0 15px;
                font-size: 20px;
            }
            .trend {
                padding: 10px 0;
            }
            .trend small {
                color: var(--muted);
            }
            .trend b {
                display: block;
                font-size: 15px;
                margin: 3px 0;
            }
            .trend span {
                color: var(--muted);
                font-size: 13px;
            }
            .suggestion {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 10px 0;
            }
            .suggestion .follow {
                margin-left: auto;
                padding: 6px 13px;
                font-size: 12px;
            }
            @media (max-width: 1050px) {
                aside {
                    display: none;
                }
                .sidebar {
                    width: 88px;
                    padding: 18px 14px;
                }
                .logo {
                    text-align: center;
                    margin-left: 0;
                }
                .nav button {
                    justify-content: center;
                    padding: 13px;
                }
                .nav button .label,
                .profile > div:not(.avatar),
                .more,
                .tweet-btn {
                    display: none;
                }
                .profile {
                    padding: 0;
                    justify-content: center;
                }
                main {
                    margin: auto;
                }
            }
            @media (max-width: 650px) {
                .app {
                    display: block;
                }
                .sidebar {
                    position: fixed;
                    bottom: 0;
                    top: auto;
                    z-index: 5;
                    width: 100%;
                    height: 62px;
                    background: white;
                    border-right: 0;
                    border-top: 1px solid var(--line);
                    padding: 5px 10px;
                }
                .logo,
                .profile {
                    display: none;
                }
                .nav {
                    flex-direction: row;
                    justify-content: space-around;
                }
                .nav button {
                    font-size: 0;
                    padding: 9px 18px;
                }
                .nav button .icon {
                    font-size: 23px;
                }
                .nav button.active {
                    background: transparent;
                }
                .nav button.active .icon {
                    transform: scale(1.12);
                }
                main {
                    width: 100%;
                    padding-bottom: 62px;
                }
                .chat-list {
                    display: none;
                }
                .chat-layout {
                    height: calc(100vh - 64px);
                }
                .back {
                    display: inline-block;
                    background: none;
                    font-size: 24px;
                    margin-right: 15px;
                }
                .topbar h2 {
                    font-size: 18px;
                }
                .composer {
                    padding: 14px;
                }
                .tweet {
                    padding: 15px;
                }
                .avatar {
                    width: 38px;
                    height: 38px;
                }
                .tools {
                    font-size: 15px;
                }
            }
        </style>
    </head>
    <body>
        <div class="app">
            <aside class="sidebar">
                <div class="logo">𝕏<span>witter</span></div>
                <nav class="nav">
                    <button class="active" data-page="home">
                        <span class="icon">⌂</span
                        ><span class="label">Beranda</span>
                    </button>
                    <button data-page="contacts">
                        <span class="icon">♧</span
                        ><span class="label">Kontak</span>
                    </button>
                    <button data-page="chat">
                        <span class="icon">✉</span
                        ><span class="label">Pesan</span>
                    </button>
                    <button>
                        <span class="icon">♡</span
                        ><span class="label">Notifikasi</span>
                    </button>
                    <button>
                        <span class="icon">⌕</span
                        ><span class="label">Jelajah</span>
                    </button>
                </nav>
                <button class="tweet-btn" onclick="focusComposer()">
                    Tweet
                </button>
                <div class="profile">
                    <div class="avatar">AR</div>
                    <div><b>Andi Ramadhan</b><br /><small>@andi_r</small></div>
                    <span class="more">•••</span>
                </div>
            </aside>
            <main>
                <section id="home" class="page active">
                    <div class="topbar"><h2>Beranda</h2></div>
                    <div class="composer">
                        <div class="avatar">AR</div>
                        <div class="composer-area">
                            <textarea
                                id="tweetInput"
                                placeholder="Apa yang sedang terjadi?"
                                rows="2"
                            ></textarea>
                            <div class="composer-footer">
                                <span class="tools">◉ ♧ ▣</span
                                ><button
                                    class="small-btn"
                                    onclick="postTweet()"
                                >
                                    Tweet
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="feed">
                        <article class="tweet">
                            <div class="avatar" style="background: #7856ff">
                                NS
                            </div>
                            <div class="tweet-body">
                                <div class="tweet-head">
                                    <b>Nadia Salsabila</b
                                    ><span class="verified">●</span
                                    ><span class="handle">@nadias</span
                                    ><span class="time">· 2j</span>
                                </div>
                                <p>
                                    Desain yang baik bukan soal membuat lebih
                                    banyak. Tapi soal menghilangkan hal yang
                                    tidak perlu.
                                </p>
                                <div class="tweet-actions">
                                    <button class="action">♡ 24</button
                                    ><button class="action">♧ 8</button
                                    ><button class="action">♤ 132</button
                                    ><button class="action">↗</button>
                                </div>
                            </div>
                        </article>
                        <article class="tweet">
                            <div class="avatar" style="background: #00a884">
                                DK
                            </div>
                            <div class="tweet-body">
                                <div class="tweet-head">
                                    <b>Dimas Kurniawan</b
                                    ><span class="handle">@dimask</span
                                    ><span class="time">· 4j</span>
                                </div>
                                <p>
                                    Selamat pagi! Hari baru, ide baru. Mari
                                    bikin sesuatu yang berarti hari ini.
                                </p>
                                <div class="tweet-actions">
                                    <button class="action">♡ 56</button
                                    ><button class="action">♧ 13</button
                                    ><button class="action">♤ 289</button
                                    ><button class="action">↗</button>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>
                <section id="contacts" class="page">
                    <div class="topbar">
                        <button class="back">‹</button>
                        <h2>Kontak</h2>
                    </div>
                    <div class="contact-header">
                        <div class="search">
                            ⌕ <input placeholder="Cari orang atau topik" />
                        </div>
                    </div>
                    <div class="contact">
                        <div class="avatar" style="background: #f45b69">SM</div>
                        <div class="contact-info">
                            <b>Sinta Maharani</b>
                            <p>@sintam · UX Researcher</p>
                        </div>
                        <button class="follow" onclick="toggleFollow(this)">
                            Ikuti
                        </button>
                    </div>
                    <div class="contact">
                        <div class="avatar" style="background: #7b61ff">BP</div>
                        <div class="contact-info">
                            <b>Bima Prasetyo</b>
                            <p>@bimap · Product Designer</p>
                        </div>
                        <button class="follow" onclick="toggleFollow(this)">
                            Ikuti
                        </button>
                    </div>
                    <div class="contact">
                        <div class="avatar" style="background: #00ba7c">LN</div>
                        <div class="contact-info">
                            <b>Laras Ningrum</b>
                            <p>@larasn · Content Creator</p>
                        </div>
                        <button
                            class="follow following"
                            onclick="toggleFollow(this)"
                        >
                            Mengikuti
                        </button>
                    </div>
                    <div class="contact">
                        <div class="avatar" style="background: #ff9f1c">RF</div>
                        <div class="contact-info">
                            <b>Raka Firmansyah</b>
                            <p>@rakaf · Software Engineer</p>
                        </div>
                        <button class="follow" onclick="toggleFollow(this)">
                            Ikuti
                        </button>
                    </div>
                </section>
                <section id="chat" class="page">
                    <div class="topbar">
                        <button class="back">‹</button>
                        <h2>Pesan</h2>
                    </div>
                    <div class="chat-layout">
                        <div class="chat-list">
                            <div class="chat-preview active">
                                <div class="avatar" style="background: #f45b69">
                                    SM
                                </div>
                                <b>Sinta</b>
                                <p>Sampai ketemu besok!</p>
                            </div>
                            <div class="chat-preview">
                                <div class="avatar" style="background: #7b61ff">
                                    BP
                                </div>
                                <b>Bima</b>
                                <p>File sudah kukirim.</p>
                            </div>
                            <div class="chat-preview">
                                <div class="avatar" style="background: #00ba7c">
                                    LN
                                </div>
                                <b>Laras</b>
                                <p>Makasih, Andi!</p>
                            </div>
                        </div>
                        <div class="chat-window">
                            <div class="chat-title">
                                <b>Sinta Maharani</b><small>@sintam</small>
                            </div>
                            <div class="messages" id="messages">
                                <div class="bubble">
                                    Hai Andi, apa kabar? Ada waktu untuk ngobrol
                                    soal proyek baru?
                                </div>
                                <div class="bubble me">
                                    Hai Sinta! Baik. Bisa, sore ini aku kosong.
                                </div>
                                <div class="bubble">Sampai ketemu besok!</div>
                            </div>
                            <form
                                class="chat-form"
                                onsubmit="sendMessage(event)"
                            >
                                <input
                                    id="messageInput"
                                    placeholder="Tulis pesan..."
                                /><button class="send">➤</button>
                            </form>
                        </div>
                    </div>
                </section>
            </main>
            <aside>
                <div class="sidebox">
                    <h3>Yang sedang tren</h3>
                    <div class="trend">
                        <small>Teknologi · Trending</small><b>#WebDevelopment</b
                        ><span>12,4 rb Tweet</span>
                    </div>
                    <div class="trend">
                        <small>Desain · Trending</small><b>Figma</b
                        ><span>8.921 Tweet</span>
                    </div>
                    <div class="trend">
                        <small>Indonesia · Trending</small><b>Selamat Pagi</b
                        ><span>5.382 Tweet</span>
                    </div>
                </div>
                <div class="sidebox">
                    <h3>Siapa yang harus diikuti</h3>
                    <div class="suggestion">
                        <div class="avatar" style="background: #f45b69">SM</div>
                        <b>Sinta<br /><small class="handle">@sintam</small></b
                        ><button class="follow">Ikuti</button>
                    </div>
                    <div class="suggestion">
                        <div class="avatar" style="background: #7b61ff">BP</div>
                        <b>Bima<br /><small class="handle">@bimap</small></b
                        ><button class="follow">Ikuti</button>
                    </div>
                </div>
            </aside>
        </div>
        <script>
            const buttons = document.querySelectorAll("[data-page]");
            buttons.forEach((btn) =>
                btn.addEventListener("click", () => {
                    document
                        .querySelectorAll(".page")
                        .forEach((p) => p.classList.remove("active"));
                    document
                        .getElementById(btn.dataset.page)
                        .classList.add("active");
                    buttons.forEach((b) => b.classList.remove("active"));
                    btn.classList.add("active");
                    window.scrollTo(0, 0);
                }),
            );
            function focusComposer() {
                document.querySelector('[data-page="home"]').click();
                document.getElementById("tweetInput").focus();
            }
            function postTweet() {
                const input = document.getElementById("tweetInput"),
                    text = input.value.trim();
                if (!text) return;
                const article = document.createElement("article");
                article.className = "tweet";
                article.innerHTML =
                    '<div class="avatar">AR</div><div class="tweet-body"><div class="tweet-head"><b>Andi Ramadhan</b><span class="verified">●</span><span class="handle">@andi_r</span><span class="time">· sekarang</span></div><p></p><div class="tweet-actions"><button class="action">♡ 0</button><button class="action">♧ 0</button><button class="action">♤ 0</button><button class="action">↗</button></div></div>';
                article.querySelector("p").textContent = text;
                document.getElementById("feed").prepend(article);
                input.value = "";
            }
            function toggleFollow(btn) {
                btn.classList.toggle("following");
                btn.textContent = btn.classList.contains("following")
                    ? "Mengikuti"
                    : "Ikuti";
            }
            function sendMessage(e) {
                e.preventDefault();
                const input = document.getElementById("messageInput"),
                    text = input.value.trim();
                if (!text) return;
                const bubble = document.createElement("div");
                bubble.className = "bubble me";
                bubble.textContent = text;
                document.getElementById("messages").appendChild(bubble);
                input.value = "";
                document.getElementById("messages").scrollTop = 99999;
            }
        </script>
    </body>
</html>
