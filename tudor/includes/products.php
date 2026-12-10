<?php
// Fetch products from MySQL; fall back to built-in data if the DB isn't set up yet.
function get_products($onlyNew) {
    $conn = db();
    $rows = [];
    if ($conn) {
        $sql = "SELECT name, price, image FROM products WHERE is_new = " . ($onlyNew ? 1 : 0) . " ORDER BY id";
        if ($res = $conn->query($sql)) { while ($r = $res->fetch_assoc()) $rows[] = $r; }
    }
    if ($rows) return $rows;
    $fallback = [
      'new' => [['LONGINES ROSE',85000,'longines.svg'],['JAZZMASTER',155000,'jazzmaster.svg'],['DREYFUSS GOLD',185000,'dreyfuss.svg'],['PORTUGUESE ROSE',125000,'portuguese.svg']],
      'all' => [['SPIRIT ROSE',195000,'spirit.svg'],['KHAKI PILOT',98000,'khaki.svg'],['JUBILEE BLACK',71000,'jubilee.svg'],['FOSSIL MES',90000,'fossil.svg'],['DUCHEN',87000,'duchen.svg']],
    ];
    return array_map(fn($r) => ['name'=>$r[0],'price'=>$r[1],'image'=>$r[2]], $fallback[$onlyNew ? 'new' : 'all']);
}
