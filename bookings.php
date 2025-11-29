<?php
require_once __DIR__ . '/../../src/inc/admin_auth.php';
require_once __DIR__ . '/../../src/inc/layout.php';

admin_require_login();
$pdo = get_db();

// Filters
$q = trim($_GET['q'] ?? '');
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($q !== '') {
	$where[] = "(b.guest_name LIKE :q OR b.guest_email LIKE :q OR r.name LIKE :q)";
	$params[':q'] = '%' . $q . '%';
}
if ($from !== '') {
	$where[] = "b.check_in >= :from";
	$params[':from'] = $from;
}
if ($to !== '') {
	$where[] = "b.check_out <= :to";
	$params[':to'] = $to;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Count total
$countSql = "
	SELECT COUNT(*) 
	FROM bookings b
	JOIN rooms r ON r.id = b.room_id
	$whereSql
";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));

// Fetch paged rows
$sql = "
	SELECT b.id, b.guest_name, b.guest_email, b.check_in, b.check_out, b.total_price, b.created_at,
	       r.name AS room_name
	FROM bookings b
	JOIN rooms r ON r.id = b.room_id
	$whereSql
	ORDER BY b.created_at DESC
	LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
	$stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php render_header('Admin · Bookings'); ?>
	<main class="container">
		<div class="header__inner" style="padding-top:24px;padding-bottom:8px;">
			<h1 style="margin:0;">Bookings</h1>
			<div>
				<a class="btn btn--outline" href="<?php echo app_url('admin/logout.php'); ?>">Logout</a>
			</div>
		</div>

		<form method="get" class="booking__form" style="margin-top:10px;">
			<div class="grid">
				<label class="field">
					<span>Search (name, email, room)</span>
					<input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="e.g. john or Deluxe">
				</label>
				<label class="field">
					<span>From (check-in)</span>
					<input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>">
				</label>
				<label class="field">
					<span>To (check-out)</span>
					<input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>">
				</label>
			</div>
			<div class="booking__actions">
				<button class="btn btn--primary" type="submit">Filter</button>
				<a class="btn btn--ghost" href="<?php echo app_url('admin/bookings.php'); ?>">Reset</a>
			</div>
		</form>

		<div style="overflow:auto; border:1px solid rgba(255,255,255,.06); border-radius:12px; margin-top:12px;">
			<table style="width:100%; border-collapse:collapse; min-width:820px;">
				<thead>
					<tr style="text-align:left; background:rgba(255,255,255,.04);">
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">#</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Room</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Guest</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Email</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Check-in</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Check-out</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Total</th>
						<th style="padding:10px 12px; border-bottom:1px solid rgba(255,255,255,.06);">Created</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!$rows): ?>
						<tr>
							<td colspan="8" style="padding:12px; color:#94a3b8;">No bookings found.</td>
						</tr>
					<?php endif; ?>
					<?php foreach ($rows as $r): ?>
					<tr>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo (int)$r['id']; ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['room_name']); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['guest_name']); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['guest_email']); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['check_in']); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['check_out']); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);">$<?php echo number_format((float)$r['total_price'], 2); ?></td>
						<td style="padding:10px 12px; border-top:1px solid rgba(255,255,255,.06);"><?php echo htmlspecialchars($r['created_at']); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php if ($pages > 1): ?>
		<nav class="booking__actions" style="justify-content:flex-end;">
			<?php
				$qs = $_GET;
				$qs['page'] = max(1, $page - 1);
				$prevUrl = app_url('admin/bookings.php') . '?' . http_build_query($qs);
				$qs['page'] = min($pages, $page + 1);
				$nextUrl = app_url('admin/bookings.php') . '?' . http_build_query($qs);
			?>
			<span style="color:#94a3b8; align-self:center;">Page <?php echo $page; ?> of <?php echo $pages; ?></span>
			<a class="btn btn--outline" href="<?php echo htmlspecialchars($prevUrl); ?>" <?php echo $page === 1 ? 'style="pointer-events:none;opacity:.5;"' : ''; ?>>Prev</a>
			<a class="btn btn--outline" href="<?php echo htmlspecialchars($nextUrl); ?>" <?php echo $page === $pages ? 'style="pointer-events:none;opacity:.5;"' : ''; ?>>Next</a>
		</nav>
		<?php endif; ?>
	</main>
<?php render_footer(); ?>



