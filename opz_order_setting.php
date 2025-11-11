<?php
!defined('EMLOG_ROOT') && exit('access denied!');

function plugin_setting_view()
{
    $db = MySql::getInstance();
    $opz_action = isset($_GET['opz_action']) ? addslashes($_GET['opz_action']) : '';

    // 删除订单
    if ($opz_action == 'delete') {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id > 0) {
            $db->query("DELETE FROM `" . DB_PREFIX . "order` WHERE id=$id");
        }
        header('Location: ./plugin.php?plugin=opz_order');
        exit;
    }

    // 新增/更新订单
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $app_name = isset($_POST['app_name']) ? addslashes($_POST['app_name']) : '';
        $order_id = isset($_POST['order_id']) ? addslashes($_POST['order_id']) : '';
        $order_uid = isset($_POST['order_uid']) ? intval($_POST['order_uid']) : 0;
        $out_trade_no = isset($_POST['out_trade_no']) ? addslashes($_POST['out_trade_no']) : '';
        $pay_type = isset($_POST['pay_type']) ? addslashes($_POST['pay_type']) : '';
        $sku_name = isset($_POST['sku_name']) ? addslashes($_POST['sku_name']) : '';
        $sku_id = isset($_POST['sku_id']) ? intval($_POST['sku_id']) : 0;
        $price = isset($_POST['price']) ? floatval($_POST['price']) : 0.00;
        $pay_price = isset($_POST['pay_price']) ? floatval($_POST['pay_price']) : 0.00;
        $refund_amount = isset($_POST['refund_amount']) ? floatval($_POST['refund_amount']) : 0.00;
        $update_time = time();

        if ($id > 0) { // 更新
            $sql = "UPDATE `" . DB_PREFIX . "order` SET 
                `app_name`='$app_name', `order_id`='$order_id', `order_uid`=$order_uid, `out_trade_no`='$out_trade_no', 
                `pay_type`='$pay_type', `sku_name`='$sku_name', `sku_id`=$sku_id, `price`=$price, `pay_price`=$pay_price, 
                `refund_amount`=$refund_amount, `update_time`=$update_time
                WHERE id=$id";
        } else { // 新增
            $create_time = time();
            $sql = "INSERT INTO `" . DB_PREFIX . "order` 
                (`app_name`, `order_id`, `order_uid`, `out_trade_no`, `pay_type`, `sku_name`, `sku_id`, `price`, `pay_price`, `refund_amount`, `update_time`, `create_time`) 
                VALUES 
                ('$app_name', '$order_id', $order_uid, '$out_trade_no', '$pay_type', '$sku_name', $sku_id, $price, $pay_price, $refund_amount, $update_time, $create_time)";
        }
        $db->query($sql);
        header('Location: ./plugin.php?plugin=opz_order');
        exit;
    }

    if ($opz_action == 'add' || $opz_action == 'edit') {
        $order = [];
        if ($opz_action == 'edit') {
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id > 0) {
                $order = $db->once_fetch_array("SELECT * FROM `" . DB_PREFIX . "order` WHERE id=$id");
            }
        }
        ?>
        <div class="container mt-4">
            <h2><?php echo $opz_action == 'add' ? '新增订单' : '编辑订单'; ?></h2>
            <form method="post" action="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order">
                <input type="hidden" name="id" value="<?php echo isset($order['id']) ? $order['id'] : 0; ?>">
                <div class="form-group">
                    <label>应用别名</label>
                    <input type="text" name="app_name" class="form-control"
                           value="<?php echo isset($order['app_name']) ? $order['app_name'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>订单编号</label>
                    <input type="text" name="order_id" class="form-control"
                           value="<?php echo isset($order['order_id']) ? $order['order_id'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>用户ID</label>
                    <input type="number" name="order_uid" class="form-control"
                           value="<?php echo isset($order['order_uid']) ? $order['order_uid'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>支付平台流水号</label>
                    <input type="text" name="out_trade_no" class="form-control"
                           value="<?php echo isset($order['out_trade_no']) ? $order['out_trade_no'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>支付方式</label>
                    <input type="text" name="pay_type" class="form-control"
                           value="<?php echo isset($order['pay_type']) ? $order['pay_type'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>商品类型</label>
                    <input type="text" name="sku_name" class="form-control"
                           value="<?php echo isset($order['sku_name']) ? $order['sku_name'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>商品ID</label>
                    <input type="number" name="sku_id" class="form-control"
                           value="<?php echo isset($order['sku_id']) ? $order['sku_id'] : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>应付金额</label>
                    <input type="text" name="price" class="form-control"
                           value="<?php echo isset($order['price']) ? $order['price'] : '0.00'; ?>" required>
                </div>
                <div class="form-group">
                    <label>实付金额</label>
                    <input type="text" name="pay_price" class="form-control"
                           value="<?php echo isset($order['pay_price']) ? $order['pay_price'] : '0.00'; ?>">
                </div>
                <div class="form-group">
                    <label>退款金额</label>
                    <input type="text" name="refund_amount" class="form-control"
                           value="<?php echo isset($order['refund_amount']) ? $order['refund_amount'] : '0.00'; ?>">
                </div>
                <button type="submit" class="btn btn-primary">保存</button>
                <a href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order" class="btn btn-secondary">取消</a>
            </form>
        </div>
        <?php
    } else {
        // 分页处理
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $perPage = 15;

        $totalRecordsResult = $db->once_fetch_array("SELECT COUNT(*) as count FROM `" . DB_PREFIX . "order`");
        $totalRecords = $totalRecordsResult['count'];
        $totalPages = ceil($totalRecords / $perPage);
        $offset = ($page - 1) * $perPage;

        // 查询订单并关联用户信息
        $query = $db->query("
            SELECT o.*, u.nickname, u.username, u.photo 
            FROM `" . DB_PREFIX . "order` o
            LEFT JOIN `" . DB_PREFIX . "user` u ON o.order_uid = u.uid
            ORDER BY o.create_time DESC 
            LIMIT $offset, $perPage
        ");

        $orders = [];
        while ($row = $db->fetch_array($query)) {
            $orders[] = $row;
        }
        ?>
        <div class="mt-4">
            <h2>订单管理</h2>
            <a href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&opz_action=add"
               class="btn btn-primary mb-3">新增订单</a>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>应用别名</th>
                        <th>订单编号</th>
                        <th>用户</th>
                        <th>支付平台流水号</th>
                        <th>支付方式</th>
                        <th>商品类型</th>
                        <th>商品ID</th>
                        <th>应付金额</th>
                        <th>实付金额</th>
                        <th>退款金额</th>
                        <th>更新时间</th>
                        <th>创建时间</th>
                        <th>操作</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['app_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                                <td title="用户名: <?php echo htmlspecialchars(isset($order['username']) ? $order['username'] : 'N/A'); ?>">
                                    <?php
                                    $avatarPath = !empty($order['photo']) ? BLOG_URL . $order['photo'] : BLOG_URL . '/admin/views/images/avatar.svg';
                                    ?>
                                    <img src="<?php echo $avatarPath; ?>" class="rounded-circle" width="26" height="26"
                                         alt="avatar">
                                    <?php echo htmlspecialchars(isset($order['nickname']) ? $order['nickname'] : '用户不存在'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($order['out_trade_no']); ?></td>
                                <td><?php echo htmlspecialchars($order['pay_type']); ?></td>
                                <td><?php echo htmlspecialchars($order['sku_name']); ?></td>
                                <td><?php echo $order['sku_id']; ?></td>
                                <td><?php echo $order['price']; ?></td>
                                <td><?php echo $order['pay_price']; ?></td>
                                <td><?php echo $order['refund_amount']; ?></td>
                                <td><?php echo date('Y-m-d H:i:s', $order['update_time']); ?></td>
                                <td><?php echo date('Y-m-d H:i:s', $order['create_time']); ?></td>
                                <td>
                                    <a href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&opz_action=edit&id=<?php echo $order['id']; ?>"
                                       class="btn btn-sm btn-info">编辑</a>
                                    <a href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&opz_action=delete&id=<?php echo $order['id']; ?>"
                                       class="btn btn-sm btn-danger" onclick="return confirm('确定要删除吗？');">删除</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14" class="text-center">没有订单记录</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- 分页导航 -->
            <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination">
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link"
                               href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&page=<?php echo $page - 1; ?>">上一页</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link"
                                   href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                            <a class="page-link"
                               href="<?= BLOG_URL ?>/admin/plugin.php?plugin=opz_order&page=<?php echo $page + 1; ?>">下一页</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
        <?php
    }
}
