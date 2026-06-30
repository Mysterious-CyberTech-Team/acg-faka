<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$devUser = $_REQUEST['user'] ?? '';
$devPass = $_REQUEST['pass'] ?? '';
$appid = $_REQUEST['appid'] ?? '';
$target_user = $_REQUEST['target_user'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
$con = $db['conn'];

// 验证开发者身份
$devInfo = verifyDeveloper($devUser, $devPass);
if (!$devInfo) {
    jsonReturn(-1, '开发者账号或密码错误');
    exit;
}

$ownerInfo = verifyApiOwner($appid, $devUser);
if (!$ownerInfo) {
    jsonReturn(-1, 'API不存在或无权操作');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找目标用户
$stmt = $con->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $target_user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
$stmt->close();

// 构建更新语句
$updateFields = [];
$types = '';
$values = [];

$editableFields = ['coin', 'exp', 'viptime', 'fjtime', 'qm', 'status', 'name', 'QQ'];
$dbFields = ['coin' => 'jb', 'exp' => 'exp', 'viptime' => 'viptime', 'fjtime' => 'fjtime', 'qm' => 'qm', 'status' => 'status', 'name' => 'name', 'QQ' => 'QQ'];

foreach ($editableFields as $field) {
    if (isset($_REQUEST[$field]) && $_REQUEST[$field] !== '') {
        $value = $_REQUEST[$field];
        $dbField = $dbFields[$field];
        $updateFields[] = "`$dbField` = ?";
        $types .= 's';
        $values[] = $value;
    }
}

if (empty($updateFields)) {
    jsonReturn(-1, '没有需要修改的字段');
    exit;
}

$types .= 's';
$values[] = $target_user;

$sql = "UPDATE `$usersj` SET " . implode(', ', $updateFields) . " WHERE `user` = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param($types, ...$values);
$stmt->execute();
$stmt->close();

addLog($appid, 'edit_user', "开发者 $devUser 编辑了用户 $target_user");
jsonReturn(1, '用户信息修改成功');
