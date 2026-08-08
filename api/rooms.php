<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();
$q=trim((string)($_GET['q']??'')); $status=trim((string)($_GET['status']??'')); $page=max(1,(int)($_GET['page']??1)); $limit=8; $offset=($page-1)*$limit;
$where=[];$params=[];
if($q!==''){ $where[]='(code LIKE ? OR name LIKE ?)'; $params[]="%{$q}%";$params[]="%{$q}%"; }
if(in_array($status,['available','occupied','reserved','maintenance'],true)){ $where[]='status=?';$params[]=$status; }
$sqlWhere=$where?'WHERE '.implode(' AND ',$where):'';
$count=db()->prepare("SELECT COUNT(*) FROM rooms {$sqlWhere}");$count->execute($params);$total=(int)$count->fetchColumn();
$stmt=db()->prepare("SELECT * FROM rooms {$sqlWhere} ORDER BY floor, code LIMIT {$limit} OFFSET {$offset}");$stmt->execute($params);$rows=$stmt->fetchAll();$pages=max(1,(int)ceil($total/$limit));
?>
<div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Mã</th><th>Tên phòng</th><th>Tầng</th><th>Diện tích</th><th>Giá thuê</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="7"><div class="empty-state">Không có phòng phù hợp.</div></td></tr><?php endif;?>
<?php foreach($rows as $row):?><tr id="room-<?=$row['id']?>"><td class="fw-semibold"><?=e($row['code'])?></td><td><?=e($row['name'])?></td><td><?=$row['floor']?></td><td><?=e((string)$row['area'])?> m²</td><td><?=money($row['monthly_price'])?></td><td><span class="badge text-bg-<?=badge_class($row['status'])?>"><?=status_label($row['status'])?></span></td><td class="text-end"><a class="btn btn-sm btn-light" href="<?=url('rooms/edit.php?id='.$row['id'])?>"><i class="bi bi-pencil"></i></a> <button class="btn btn-sm btn-outline-danger" data-ajax-action="api/delete-room.php?id=<?=$row['id']?>" data-confirm-title="Xóa phòng <?=e($row['code'])?>?"><i class="bi bi-trash"></i></button></td></tr><?php endforeach;?></tbody></table></div>
<?php if($pages>1):?><nav class="mt-3"><ul class="pagination pagination-sm mb-0"><?php for($i=1;$i<=$pages;$i++):?><li class="page-item <?=$i===$page?'active':''?>"><a class="page-link" href="#" data-page="<?=$i?>"><?=$i?></a></li><?php endfor;?></ul></nav><?php endif;?>
