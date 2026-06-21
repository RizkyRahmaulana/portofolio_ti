<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Industrial Tech Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bento-container">
        
        <header class="cyber-card grid-col-3">
            <div class="hero-wrapper">
                <img src="FotoRizky.jpeg" alt="Hex Profile" class="profile-hex">
                <div class="hero-info">
                    <h2>Halo Rizky Rahmaulana Mahasiswa TI</h2>
                    <p>Web Developer | Informatics </p>
                    <p>Engineering Universitas Islam Riau</p>

                </div>
            </div>
        </header>

        <article id="about" class="cyber-card grid-col-1">
            <h2 class="tech-title">Tentang Saya</h2>
            <p style="font-size: 0.9rem; line-height: 1.6;">Saya adalah mahasiswa Teknik Informatika yang sedang mendalami teknologi pengembangan web khusus di isi front end menggunakan HTML dan CSS.</p>
        </article>

        <section id="education" class="cyber-card grid-col-2">
            <h2 class="tech-title">Riwayat Pendidikan</h2>
            <div class="table-responsive">
                <table class="minimal-table">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Institusi</th>
                            <th>Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2022 - 2024</td>
                            <td>SMKN 01 Sungai Apit</td>
                            <td>Teknik Komputer Jaringan</td>
                        </tr>
                        <tr>
                            <td>2024 - Sekarang</td>
                            <td>Universitas Islam Riau</td>
                            <td>Teknik Informatika</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="todo-app" class="cyber-card grid-col-2">
            <h2 class="tech-title">My Task</h2>
            <form action="proses_todo.php" method="POST" class="todo-input-row">
                <div class="input-container" style="flex: 1;">
                    <input type="text" name="task_text" placeholder="Tambahkan tugas atau kata baru.." required>
                </div>
                <button type="submit" name="add_task" class="btn-cyber">Add</button>
            </form>

            <ul id="todo-list">
                <?php
                $query = mysqli_query($conn, "SELECT * FROM todos ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($query)) {
                    $item_class = ($row['completed'] == 1) ? 'completed' : 'normal';
                    $text_class = ($row['completed'] == 1) ? 'done' : '';
                ?>
                    <li class="todo-item <?php echo $item_class; ?>">
                        <a href="proses_todo.php?toggle=<?php echo $row['id']; ?>&status=<?php echo $row['completed']; ?>" class="todo-text <?php echo $text_class; ?>">
                            > <?php echo htmlspecialchars($row['task_text']); ?>
                        </a>
                        <a href="proses_todo.php?delete=<?php echo $row['id']; ?>" class="todo-delete-btn" style="text-decoration: none;">
                            &times;
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </section>

        <section id="contact" class="cyber-card grid-col-1">
            <h2 class="tech-title">Hubungi Saya</h2>
            <form action="" method="POST" class="form-tech">
                <div class="input-container">
                    <input type="text" placeholder="Nama Lengkap :" required>
                </div>
                <div class="input-container">
                    <input type="email" placeholder="Isi Email@gmail.com" required>
                </div>
                <textarea rows="2" placeholder="Pesan :" required></textarea>
                <button type="submit" class="btn-cyber" style="width: 100%;">Kirim Pesan</button>
            </form>
        </section>

    </div>

    <nav class="navbar">
        <div class="nav-logo">MyPortofolio<span></div>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#education">Home</a></li>
            <li><a href="#todo-app">Todo List</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><button id="theme-toggle" class="btn-theme">🌙</button></li>
        </ul>
    </nav>

    <script src="skript.js"></script>
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            themeToggle.textContent = "☀️";
        }
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            if(document.body.classList.contains('dark')) {
                themeToggle.textContent = "☀️";
                localStorage.setItem('theme', 'dark');
            } else {
                themeToggle.textContent = "🌙";
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>