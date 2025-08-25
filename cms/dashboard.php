<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

$eventsFile = __DIR__ . '/events.json';
$events = [];

if (file_exists($eventsFile)) {
    $events = json_decode(file_get_contents($eventsFile), true);
    if ($events === null) $events = [];
}

// přidání nové akce
if (isset($_POST['add_event'])) {
    $newEvent = [
        'day'      => $_POST['day'],
        'month'    => $_POST['month'],
        'year'     => $_POST['year'],
        'title'    => $_POST['title'],
        'time'     => $_POST['time'],
        'place'    => $_POST['place'],
        'capacity' => $_POST['capacity'],
        'desc'     => $_POST['desc'],
        'status'   => 'upcoming'
    ];
    $events[] = $newEvent;
    file_put_contents($eventsFile, json_encode($events, JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
    exit;
}

// editace akce
if (isset($_POST['edit_event'])) {
    $id = (int)$_POST['id'];
    if (isset($events[$id])) {
        $events[$id] = [
            'day'      => $_POST['day'],
            'month'    => $_POST['month'],
            'year'     => $_POST['year'],
            'title'    => $_POST['title'],
            'time'     => $_POST['time'],
            'place'    => $_POST['place'],
            'capacity' => $_POST['capacity'],
            'desc'     => $_POST['desc'],
            'status'   => $_POST['status']
        ];
        file_put_contents($eventsFile, json_encode($events, JSON_PRETTY_PRINT));
    }
    header("Location: dashboard.php");
    exit;
}

// smazání akce
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (isset($events[$id])) {
        unset($events[$id]);
        $events = array_values($events);
        file_put_contents($eventsFile, json_encode($events, JSON_PRETTY_PRINT));
    }
    header("Location: dashboard.php");
    exit;
}

// změna statusu
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    if (isset($events[$id])) {
        $events[$id]['status'] = ($events[$id]['status'] === 'upcoming') ? 'past' : 'upcoming';
        file_put_contents($eventsFile, json_encode($events, JSON_PRETTY_PRINT));
    }
    header("Location: dashboard.php");
    exit;
}

// pokud editujeme
$editEvent = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    if (isset($events[$id])) {
        $editEvent = $events[$id];
        $editEvent['id'] = $id;
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Admin panel - Akce</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0; padding: 0;
            background: #eef2f7;
            color: #333;
        }
        header {
            background: linear-gradient(90deg, #0d6efd, #0b5ed7);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        header h1 { margin: 0; font-size: 28px; }
        header a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        header a:hover { text-decoration: underline; }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }
        h2 {
            color: #0d6efd;
            margin-top: 0;
            border-bottom: 2px solid #e6ecf5;
            padding-bottom: 6px;
        }
        form input, form textarea, form select, form button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        form button {
            background: #0d6efd;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        form button:hover {
            background: #084298;
        }
        .events-list {
            margin-top: 30px;
        }
        .event-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f9fbff;
            border: 1px solid #d6e4ff;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .event-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .event-info {
            flex: 1;
        }
        .event-info h3 {
            margin: 0;
            color: #0d6efd;
            font-size: 18px;
        }
        .event-info small {
            color: #666;
        }
        .actions a {
            margin-left: 8px;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-edit { background: #0dcaf0; color: #fff; }
        .btn-edit:hover { background: #0aa2c0; }
        .btn-toggle { background: #ffc107; color: #000; }
        .btn-toggle:hover { background: #e0a800; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-delete:hover { background: #bb2d3b; }
    </style>
</head>
<body>
    <header>
        <h1>Admin panel - Akce</h1>
        <a href="logout.php">Odhlásit se</a>
    </header>

    <div class="container">
        <h2><?php echo $editEvent ? "Upravit akci" : "Přidat novou akci"; ?></h2>
        <form method="post">
            <?php if ($editEvent): ?>
                <input type="hidden" name="edit_event" value="1">
                <input type="hidden" name="id" value="<?php echo $editEvent['id']; ?>">
            <?php else: ?>
                <input type="hidden" name="add_event" value="1">
            <?php endif; ?>
            <input type="text" name="day" placeholder="Den" required value="<?php echo $editEvent['day'] ?? ''; ?>">
            <input type="text" name="month" placeholder="Měsíc (zkratka)" required value="<?php echo $editEvent['month'] ?? ''; ?>">
            <input type="text" name="year" placeholder="Rok" required value="<?php echo $editEvent['year'] ?? ''; ?>">
            <input type="text" name="title" placeholder="Název akce" required value="<?php echo $editEvent['title'] ?? ''; ?>">
            <input type="text" name="time" placeholder="Čas" required value="<?php echo $editEvent['time'] ?? ''; ?>">
            <input type="text" name="place" placeholder="Místo" required value="<?php echo $editEvent['place'] ?? ''; ?>">
            <input type="text" name="capacity" placeholder="Kapacita" value="<?php echo $editEvent['capacity'] ?? ''; ?>">
            <textarea name="desc" rows="3" placeholder="Popis akce"><?php echo $editEvent['desc'] ?? ''; ?></textarea>
            <?php if ($editEvent): ?>
                <select name="status">
                    <option value="upcoming" <?php echo $editEvent['status']==='upcoming'?'selected':''; ?>>Nadcházející</option>
                    <option value="past" <?php echo $editEvent['status']==='past'?'selected':''; ?>>Proběhlá</option>
                </select>
            <?php endif; ?>
            <button type="submit"><?php echo $editEvent ? "✏️ Uložit změny" : "💾 Uložit akci"; ?></button>
        </form>

        <div class="events-list">
            <h2>Seznam akcí</h2>
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $id => $e): ?>
                    <div class="event-card">
                        <div class="event-info">
                            <h3><?php echo htmlspecialchars($e['title']); ?></h3>
                            <small><?php echo $e['day']." ".$e['month']." ".$e['year']." • ".$e['place']." • ".$e['status']; ?></small>
                        </div>
                        <div class="actions">
                            <a href="?edit=<?php echo $id; ?>" class="btn-edit">Upravit</a>
                            <a href="?toggle=<?php echo $id; ?>" class="btn-toggle">Přesunout</a>
                            <a href="?delete=<?php echo $id; ?>" class="btn-delete" onclick="return confirm('Opravdu smazat tuto akci?')">Smazat</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><i>Žádné akce zatím nejsou přidány.</i></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
