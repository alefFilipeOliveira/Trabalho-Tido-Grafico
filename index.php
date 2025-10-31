<?php
require_once 'conn.php';

$notice = '';

// Insert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'insert') {
    $ano = intval($_POST['ano'] ?? 0);
    $gasolina = floatval($_POST['gasolina'] ?? 0);
    $cesta = floatval($_POST['cesta_basica'] ?? 0);
    $dolar = floatval($_POST['dolar'] ?? 0);
    if ($ano > 0) {
        $stmt = $pdo->prepare("INSERT INTO indicadores (ano, gasolina, cesta_basica, dolar) VALUES (:ano, :gasolina, :cesta, :dolar)");
        try {
            $stmt->execute([':ano'=>$ano, ':gasolina'=>$gasolina, ':cesta'=>$cesta, ':dolar'=>$dolar]);
            $notice = 'Registro adicionado.';
        } catch (PDOException $e) {
            $notice = 'Erro ao adicionar: ' . $e->getMessage();
        }
    } else {
        $notice = 'Ano inválido.';
    }
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $ano = intval($_POST['ano'] ?? 0);
    $gasolina = floatval($_POST['gasolina'] ?? 0);
    $cesta = floatval($_POST['cesta_basica'] ?? 0);
    $dolar = floatval($_POST['dolar'] ?? 0);
    if ($id>0) {
        $stmt = $pdo->prepare("UPDATE indicadores SET ano=:ano, gasolina=:gasolina, cesta_basica=:cesta, dolar=:dolar WHERE id=:id");
        try {
            $stmt->execute([':ano'=>$ano, ':gasolina'=>$gasolina, ':cesta'=>$cesta, ':dolar'=>$dolar, ':id'=>$id]);
            $notice = 'Registro atualizado.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $notice = 'Erro ao atualizar: ' . $e->getMessage();
        }
    } else {
        $notice = 'ID inválido.';
    }
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id>0) {
        $stmt = $pdo->prepare("DELETE FROM indicadores WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        header('Location: index.php?deleted=1');
        exit;
    }
}

// Fetch all
$stmt = $pdo->query("SELECT * FROM indicadores ORDER BY ano ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// For edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    if ($id>0) {
        $stmt = $pdo->prepare("SELECT * FROM indicadores WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        $edit = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Atividade 155-169 — Indicadores (2000-2025)</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <h1>Indicadores: Gasolina, Cesta Básica e Dólar (2000–2025)</h1>

  <?php if(isset($_GET['deleted'])): ?><div class="notice">Registro excluído.</div><?php endif; ?>
  <?php if($notice): ?><div class="notice"><?=htmlspecialchars($notice)?></div><?php endif; ?>

  <section class="card">
    <h2><?php echo $edit ? 'Editar Registro' : 'Adicionar Registro'; ?></h2>
    <form id="form" method="post" onsubmit="return validate();">
      <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'insert'; ?>">
      <input type="hidden" name="id" id="id" value="<?php echo $edit ? htmlspecialchars($edit['id']) : ''; ?>">

      <label for="ano">Ano</label>
      <input id="ano" name="ano" type="number" min="1900" max="2100" required value="<?php echo $edit ? htmlspecialchars($edit['ano']) : ''; ?>">

      <label for="gasolina">Gasolina (R$)</label>
      <input id="gasolina" name="gasolina" type="number" step="0.01" required value="<?php echo $edit ? htmlspecialchars($edit['gasolina']) : ''; ?>">

      <label for="cesta_basica">Cesta Básica (R$)</label>
      <input id="cesta_basica" name="cesta_basica" type="number" step="0.01" required value="<?php echo $edit ? htmlspecialchars($edit['cesta_basica']) : ''; ?>">

      <label for="dolar">Dólar (US$)</label>
      <input id="dolar" name="dolar" type="number" step="0.01" required value="<?php echo $edit ? htmlspecialchars($edit['dolar']) : ''; ?>">

      <button type="submit"><?php echo $edit ? 'Salvar' : 'Adicionar'; ?></button>
      <?php if($edit): ?><a class="btn cancel" href="index.php">Cancelar</a><?php endif; ?>
    </form>
  </section>

  <section class="card">
    <h2>Dados Cadastrados</h2>
    <?php if(count($rows)===0): ?>
      <p class="muted">Nenhum registro.</p>
    <?php else: ?>
      <table class="data-table">
        <thead><tr><th>Ano</th><th>Gasolina</th><th>Cesta Básica</th><th>Dólar</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?=htmlspecialchars($r['ano'])?></td>
            <td><?=htmlspecialchars($r['gasolina'])?></td>
            <td><?=htmlspecialchars($r['cesta_basica'])?></td>
            <td><?=htmlspecialchars($r['dolar'])?></td>
            <td class="actions">
              <a class="btn edit" href="index.php?edit=<?=urlencode($r['id'])?>">Editar</a>
              <a class="btn del" href="index.php?delete=<?=urlencode($r['id'])?>" onclick="return confirm('Confirma exclusão?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    <p class="muted">Veja o gráfico com todos os anos: <a class="link" href="grafico.php">Abrir gráfico</a></p>
  </section>
</main>

<script>
function validate(){
  const ano = document.getElementById('ano').value.trim();
  const g = document.getElementById('gasolina').value.trim();
  const c = document.getElementById('cesta_basica').value.trim();
  const d = document.getElementById('dolar').value.trim();
  if(!ano || !g || !c || !d){ alert('Preencha todos os campos'); return false; }
  return true;
}
</script>
</body>
</html>