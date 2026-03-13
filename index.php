<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новостной портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- ШАПКА С НАВИГАЦИЕЙ -->
    <header class="header">
        <div class="container">
            <h1 class="logo">📰 Новостной портал</h1>
            <nav class="nav">
                <button class="nav-btn active" onclick="showPage('news')">Новости</button>
                <button class="nav-btn" onclick="showPage('register')">Регистрация</button>
                <button class="nav-btn" onclick="showPage('login')">Вход</button>
                <button class="nav-btn" onclick="showPage('admin')">Админ-панель</button>
                <button class="nav-btn" onclick="showPage('add')">Добавить</button>
                <button class="nav-btn" onclick="showPage('edit')">Редактировать</button>
            </nav>
        </div>
    </header>

    <!-- СТРАНИЦА 1: НОВОСТИ -->
    <div id="news-page" class="page active">
        <div class="container">
            <h2 class="page-title">Последние новости</h2>
            <div class="news-container">
                <!-- Новость 1 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/r/1773425594664403_rFpWIj4R.jpg" alt="Иран">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">В Иране заявили о повреждении свыше 9,6 тыс. гражданских объектов</h3>
                        <div class="news-date">17 января 2026, 05:45</div>
                    </div>
                </div>
                <!-- Новость 2 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/j/1773428126513826_jgqzdVq7.jpg" alt="Швеция">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">В Швеции задержали капитана судна Sea Owl</h3>
                        <div class="news-date">17 января 2026, 05:45</div>
                    </div>
                </div>
                <!-- Новость 3 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/h/1773426608120660_hD2OIpYJ.jpg" alt="Трамп">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Вэнс: Трамп хочет урегулирования на Украине и восстановления торговли с РФ</h3>
                        <div class="news-date">17 января 2026, 05:45</div>
                    </div>
                </div>
                <!-- Новость 4 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2025/06/23/a/1750690409815850_acp74una.jpg" alt="Орбан">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Орбан: события вокруг Ирана показали, что отказ ЕС от нефти и газа РФ был ошибкой</h3>
                        <div class="news-date">17 января 2026, 05:45</div>
                    </div>
                </div>
                <!-- Новость 5 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/U/1773425705055445_UFuhLLCw.jpg" alt="Многодетная семья">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Минтруд планирует обновить правила назначения единого пособия многодетным</h3>
                        <div class="news-date">17 января 2026, 05:45</div>
                    </div>
                </div>
                <!-- Новость 6 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/D/1773426467315070_D7ZRqnzq.jpg" alt="МИД РФ">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">МИД РФ: ЕС в ситуации с "Дружбой" больше защищает интересы Киева</h3>
                        <div class="news-date">17 января 2006, 05:15</div>
                    </div>
                </div>
                <!-- Новость 7 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/U/1773420724089889_Uh0kaq9p.jpg" alt="Экс-главу">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Экс-главу Минстроя Северной Осетии Моргоева арестовали</h3>
                        <div class="news-date">17 января 2006, 05:10</div>
                    </div>
                </div>
                <!-- Новость 8 -->
                <div class="news-card">
                    <div class="news-image">
                        <img src="https://cdn-storage-media.tass.ru/resize/688x456/tass_media/2026/03/13/i/1773417489064335_iIwcH8Hl.jpg" alt="Вице-президента">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Вице-президента "Атомстройэкспорта" Виханского арестовали</h3>
                        <div class="news-date">17 января 2006, 05:10</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
           
    <!-- СТРАНИЦА 2: РЕГИСТРАЦИЯ -->
    <div id="register-page" class="page">
        <div class="container">
            <h2 class="page-title">Регистрация</h2>
            <div class="form-container">
                <form id="registerForm" onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Логин:</label>
                        <input type="text" id="regLogin" placeholder="Введите логин" required>
                    </div>
                    <div class="form-group">
                        <label>Почта:</label>
                        <input type="email" id="regEmail" placeholder="Введите email" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль:</label>
                        <input type="password" id="regPassword" placeholder="Введите пароль" required>
                    </div>
                    <div class="form-group">
                        <label>Подтверждение пароля:</label>
                        <input type="password" id="regConfirm" placeholder="Повторите пароль" required>
                    </div>
                    <button type="submit" class="btn">Зарегистрироваться</button>
                </form>
                <div class="form-link">
                    Есть аккаунт? <a onclick="showPage('login')">Войти</a>
                </div>
                <div id="registerMessage" class="message"></div>
            </div>
        </div>
    </div>

    <!-- СТРАНИЦА 3: ВХОД -->
    <div id="login-page" class="page">
        <div class="container">
            <h2 class="page-title">Вход</h2>
            <div class="form-container">
                <form id="loginForm" onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label>Логин:</label>
                        <input type="text" id="loginUsername" placeholder="Введите логин" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль:</label>
                        <input type="password" id="loginPassword" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit" class="btn">Войти</button>
                </form>
                <div class="form-link">
                    Нет аккаунта? <a onclick="showPage('register')">Зарегистрироваться</a>
                </div>
                <div id="loginMessage" class="message"></div>
            </div>
        </div>
    </div>

    <!-- СТРАНИЦА 4: АДМИН-ПАНЕЛЬ -->
    <div id="admin-page" class="page">
        <div class="container">
            <h2 class="page-title">Админ-панель</h2>
            <div class="admin-container">
                <button class="add-button" onclick="showPage('add')">+ Добавить новую запись</button>
                
                <table id="newsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Text</th>
                            <th>Date</th>
                            <th>Обновить</th>
                            <th>Удалить</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Данные будут вставляться через JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- СТРАНИЦА 5: ДОБАВЛЕНИЕ -->
    <div id="add-page" class="page">
        <div class="container">
            <h2 class="page-title">Добавить запись</h2>
            <div class="form-container">
                <form id="addForm" onsubmit="handleAdd(event)">
                    <div class="form-group">
                        <label>ID:</label>
                        <input type="number" id="addId" placeholder="Введите ID" required>
                    </div>
                    <div class="form-group">
                        <label>Title (заголовок):</label>
                        <input type="text" id="addTitle" placeholder="Введите заголовок" required>
                    </div>
                    <div class="form-group">
                        <label>Text (текст):</label>
                        <input type="text" id="addText" placeholder="Введите текст" required>
                    </div>
                    <div class="form-group">
                        <label>Date (дата):</label>
                        <input type="date" id="addDate" required>
                    </div>
                    <button type="submit" class="btn">Сохранить</button>
                </form>
                <div class="back-link">
                    <a onclick="showPage('admin')">← Вернуться в админ-панель</a>
                </div>
                <div id="addMessage" class="message"></div>
            </div>
        </div>
    </div>

    <!-- СТРАНИЦА 6: РЕДАКТИРОВАНИЕ -->
    <div id="edit-page" class="page">
        <div class="container">
            <h2 class="page-title">Редактировать запись</h2>
            <div class="form-container">
                <form id="editForm" onsubmit="handleEdit(event)">
                    <div class="form-group">
                        <label>ID:</label>
                        <input type="number" id="editId" readonly>
                    </div>
                    <div class="form-group">
                        <label>Title (заголовок):</label>
                        <input type="text" id="editTitle" required>
                    </div>
                    <div class="form-group">
                        <label>Text (текст):</label>
                        <input type="text" id="editText" required>
                    </div>
                    <div class="form-group">
                        <label>Date (дата):</label>
                        <input type="date" id="editDate" required>
                    </div>
                    <button type="submit" class="btn">Обновить</button>
                </form>
                <div class="back-link">
                    <a onclick="showPage('admin')">← Вернуться в админ-панель</a>
                </div>
                <div id="editMessage" class="message"></div>
            </div>
        </div>
    </div>

    <!-- ПОДВАЛ -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Новостной портал. Все права защищены.</p>
        </div>
    </footer>

    <!-- СКРИПТ ДЛЯ РАБОТЫ ВСЕХ КНОПОК -->
    <script>
        // Массив для хранения новостей
        let newsData = [
            { id: 1, title: 'Новость про Уганду', text: 'Лидера оппозиции Уганды похитили на военном вертолете', date: '2026-01-17' },
            { id: 2, title: 'Пожар в Якутии', text: 'В результате пожара погибли трое детей', date: '2026-01-17' },
            { id: 3, title: 'Освобождение Жовтневого', text: 'Бойцы ВС РФ рассказали подробности', date: '2026-01-17' },
            { id: 4, title: 'Президент Франции', text: 'Пришел на встречу в темных очках', date: '2026-01-17' }
        ];

        // Функция переключения страниц
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            document.getElementById(pageId + '-page').classList.add('active');
            
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            const buttons = document.querySelectorAll('.nav-btn');
            for(let btn of buttons) {
                if(btn.textContent.toLowerCase().includes(pageId)) {
                    btn.classList.add('active');
                    break;
                }
            }
            
            window.scrollTo(0, 0);
            
            // Если открыли админку - обновляем таблицу
            if (pageId === 'admin') {
                updateTable();
            }
        }

        // Обновление таблицы в админке
        function updateTable() {
            const tbody = document.getElementById('tableBody');
            if (!tbody) return;
            
            let html = '';
            newsData.forEach(item => {
                html += `<tr>
                    <td>${item.id}</td>
                    <td>${item.title}</td>
                    <td>${item.text}</td>
                    <td>${item.date}</td>
                    <td><button class="action-link update-link" onclick="editNews(${item.id})">✎ Обновить</button></td>
                    <td><button class="action-link delete-link" onclick="deleteNews(${item.id})">✖ Удалить</button></td>
                </tr>`;
            });
            tbody.innerHTML = html;
        }

        // Регистрация
        function handleRegister(event) {
            event.preventDefault();
            const login = document.getElementById('regLogin').value;
            const email = document.getElementById('regEmail').value;
            const password = document.getElementById('regPassword').value;
            const confirm = document.getElementById('regConfirm').value;
            
            if (password !== confirm) {
                showMessage('registerMessage', '❌ Пароли не совпадают!', 'error');
                return;
            }
            
            showMessage('registerMessage', '✅ Регистрация прошла успешно! Можете войти.', 'success');
            event.target.reset();
        }

        // Вход
        function handleLogin(event) {
            event.preventDefault();
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            
            showMessage('loginMessage', '✅ Вы успешно вошли в систему!', 'success');
            event.target.reset();
        }

        // Добавление новости
        function handleAdd(event) {
            event.preventDefault();
            
            const newNews = {
                id: parseInt(document.getElementById('addId').value),
                title: document.getElementById('addTitle').value,
                text: document.getElementById('addText').value,
                date: document.getElementById('addDate').value
            };
            
            // Проверяем, есть ли уже такое ID
            if (newsData.some(item => item.id === newNews.id)) {
                showMessage('addMessage', '❌ Запись с таким ID уже существует!', 'error');
                return;
            }
            
            newsData.push(newNews);
            showMessage('addMessage', '✅ Запись успешно добавлена!', 'success');
            event.target.reset();
            setTodayDate();
        }

        // Редактирование
        function editNews(id) {
            const news = newsData.find(item => item.id === id);
            if (news) {
                document.getElementById('editId').value = news.id;
                document.getElementById('editTitle').value = news.title;
                document.getElementById('editText').value = news.text;
                document.getElementById('editDate').value = news.date;
                showPage('edit');
            }
        }

        function handleEdit(event) {
            event.preventDefault();
            
            const id = parseInt(document.getElementById('editId').value);
            const title = document.getElementById('editTitle').value;
            const text = document.getElementById('editText').value;
            const date = document.getElementById('editDate').value;
            
            const index = newsData.findIndex(item => item.id === id);
            if (index !== -1) {
                newsData[index] = { id, title, text, date };
                showMessage('editMessage', '✅ Запись успешно обновлена!', 'success');
                setTimeout(() => showPage('admin'), 1000);
            }
        }

        // Удаление
        function deleteNews(id) {
            if (confirm('Вы уверены, что хотите удалить эту запись?')) {
                newsData = newsData.filter(item => item.id !== id);
                updateTable();
                alert('✅ Запись удалена!');
            }
        }

        // Показ сообщений
        function showMessage(elementId, text, type) {
            const element = document.getElementById(elementId);
            if (element) {
                element.textContent = text;
                element.className = 'message ' + type;
                setTimeout(() => {
                    element.textContent = '';
                    element.className = 'message';
                }, 3000);
            }
        }

        // Установка сегодняшней даты
        function setTodayDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            const todayStr = `${year}-${month}-${day}`;
            
            document.querySelectorAll('input[type="date"]').forEach(input => {
                if (!input.value) {
                    input.value = todayStr;
                }
            });
        }

        // Запуск при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            setTodayDate();
            updateTable();
        });
    </script>
</body>
</html>


