    <?php
    $id = $_GET["id"];

    include "../controllers/ControllerTarefa.php";

    $controller = new ControllerTarefa();
    if($tarefa = $controller->buscarTarefa($id)){
        $controller->excluir($id);
    }
    ?>