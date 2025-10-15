<?php
define('BASE_PATH', __DIR__); 

require_once BASE_PATH . '/models/DataRequest.php';

$dr = new DataRequest();
$qtClientes     = $dr->dadosClientes('c');
$qtUsuarios     = $dr->dadosUsuarios('c');
$qtFornecedores = $dr->dadosFornecedores('c');
?>

<?php $pageTitle = 'Dashboard | Multidados TI'; ?>
<?php include_once __DIR__ . '/../src/views/includes/head.php'; ?>

<body class="page-header-fixed">

  <?php include_once __DIR__ . '/../src/views/includes/cabecalho.php'; ?>

  <div class="clearfix"></div>

  <div class="page-container">
    <?php include_once __DIR__ . '/../src/views/includes/menu.php'; ?>

    <div class="page-content-wrapper">
      <div class="page-content">

        <!-- PAGE HEADER -->
        <div class="row">
          <div class="col-md-12">
            <h3 class="page-title">
              Dashboard <small>tudo que você precisa à um click.</small>
            </h3>
            <ul class="page-breadcrumb breadcrumb">
              <li>
                <i class="fa fa-home"></i>
                <a href="index.php">Home</a>
                <i class="fa fa-angle-right"></i>
              </li>
              <li><a href="#">Dashboard</a></li>
              <li class="pull-right">
                <div id="dashboard-report-range" class="dashboard-date-range tooltips" data-placement="top" data-original-title="Change dashboard date range">
                  <i class="fa fa-calendar"></i><span></span><i class="fa fa-angle-down"></i>
                </div>
              </li>
            </ul>
          </div>
        </div>

      <!-- DASHBOARD STATS -->
      <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
          <div class="dashboard-stat blue" data-tipo="clientes">
            <div class="visual"><i class="fa fa-shopping-cart"></i></div>
            <div class="details">
              <div class="number"><?= htmlspecialchars((string)$qtClientes) ?></div>
              <div class="desc">Clientes</div>
            </div>
            <a class="more" href="#">Visualizar <i class="m-icon-swapright m-icon-white"></i></a>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
          <div class="dashboard-stat green" data-tipo="usuarios">
            <div class="visual"><i class="fa fa-group"></i></div>
            <div class="details">
              <div class="number"><?= htmlspecialchars((string)$qtUsuarios) ?></div>
              <div class="desc">Usuários</div>
            </div>
            <a class="more" href="#">Visualizar <i class="m-icon-swapright m-icon-white"></i></a>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
          <div class="dashboard-stat purple" data-tipo="fornecedores">
            <div class="visual"><i class="fa fa-globe"></i></div>
            <div class="details">
              <div class="number"><?= htmlspecialchars((string)$qtFornecedores) ?></div>
              <div class="desc">Fornecedores</div>
            </div>
            <a class="more" href="#">Visualizar <i class="m-icon-swapright m-icon-white"></i></a>
          </div>
        </div>
      </div>

        <!-- TABELA -->
        <div class="row">
          <div class="col-md-12">
            <div id="simple-table-portlet" class="portlet box grey">
              <div class="portlet-title">
                <div class="caption"><i class="fa fa-folder-open"></i>Tabela Simples</div>
                <div class="tools">
                  <a href="javascript:;" class="collapse"></a>
                  <a href="#portlet-config" data-toggle="modal" class="config"></a>
                  <a href="javascript:;" class="reload"></a>
                  <a href="javascript:;" class="remove"></a>
                </div>
              </div>
              <div class="portlet-body">
                <div class="table-responsive">
                  <table id="simple-table" class="table table-hover">
                    <thead></thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /.page-content -->
    </div><!-- /.page-content-wrapper -->
  </div><!-- /.page-container -->

  <?php include_once __DIR__ . '/../src/views/includes/rodape.php'; ?>
  <?php include_once __DIR__ . '/../src/views/includes/scripts.php'; ?>

</body>
</html>
