<?php
require_once 'conn.php';

// Fetch ordered by year
$stmt = $pdo->query("SELECT ano, gasolina, cesta_basica, dolar FROM indicadores ORDER BY ano ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare JS array: ['Ano','Gasolina','Cesta Básica','Dólar']
$data = [['Ano','Gasolina (R$)','Cesta Básica (R$)','Dólar (US$)']];
foreach($rows as $r){
    $data[] = [(int)$r['ano'], (float)$r['gasolina'], (float)$r['cesta_basica'], (float)$r['dolar']];
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gráfico — Atividade (2000-2025)</title>
<link rel="stylesheet" href="style.css">
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
google.charts.load('current', {'packages':['corechart','line']});
google.charts.setOnLoadCallback(drawChart);
function drawChart(){
  const data = google.visualization.arrayToDataTable(<?= json_encode($data, JSON_UNESCAPED_UNICODE) ?>);
  const options = {
    title: 'Gasolina, Cesta Básica e Dólar (2000–2025)',
    backgroundColor: '#0f1115',
    titleTextStyle: {color:'#EEE', fontSize:16},
    legend: {textStyle:{color:'#DDD'}},
    hAxis: {title:'Ano', textStyle:{color:'#DDD'}, titleTextStyle:{color:'#DDD'}},
    vAxis: {textStyle:{color:'#DDD'}},
    series: {
      0: {targetAxisIndex:0},
      1: {targetAxisIndex:0},
      2: {targetAxisIndex:1}
    },
    vAxes: {
      0: {title:'Reais (R$)', textStyle:{color:'#DDD'}},
      1: {title:'Dólar (US$)', textStyle:{color:'#DDD'}}
    },
    chartArea: {left:70, top:60, width:'80%', height:'70%'}
  };
  const chart = new google.visualization.LineChart(document.getElementById('chart_div'));
  chart.draw(data, options);
}
window.addEventListener('resize', drawChart);
</script>
</head>
<body>
<main class="container">
  <h1>Gráfico: Gasolina / Cesta Básica / Dólar</h1>
  <section class="card">
    <div id="chart_div" style="width:100%;height:520px;"></div>
  </section>
  <p class="muted">Voltar: <a class="link" href="index.php">CRUD</a></p>
</main>
</body>
</html>