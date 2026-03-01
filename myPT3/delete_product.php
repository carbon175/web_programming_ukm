<?php
// 包含产品数组的代码
include 'products.php';

// 确保有传递产品ID
if(isset($_GET['pid'])) {
    $pid = $_GET['pid'];

    // 查找要删除的产品在数组中的位置
    $key = array_search($pid, array_column($products, 'pid'));

    // 如果产品存在于数组中，就删除它
    if($key !== false) {
        unset($products[$key]);
        // 重新索引数组
        $products = array_values($products);
    }
}

// 将更新后的产品数组保存回文件中（如果需要）
 file_put_contents('products.php', '<?php $products = ' . var_export($products, true) . ';');

// 重定向回产品列表页面
header('Location: products.php');
exit;
?>
