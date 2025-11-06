<?php

	require "../../app_lista_tarefas/tarefa.model.php";
	require "../../app_lista_tarefas/tarefa.service.php";
	require "../../app_lista_tarefas/conexao.php";

	$acao = isset($_GET['acao']) ? $_GET['acao'] : $acao;

	if (isset($_GET['acao']) && $_GET['acao'] == 'inserir') {
		$tarefa = new Tarefa();
		$tarefa->__set('tarefa', $_POST['tarefa']);

		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		$tarefaService->inserir();

		header('Location: nova_tarefa.php?inclusao=1');
	}elseif($acao == 'recuperar'){

		$tarefa = new Tarefa();
		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		$show = $tarefaService->recuperar();

	}elseif($acao == 'atualizar'){

		$tarefa = new Tarefa();
		$tarefa->__set('id', $_POST['id']);
		$tarefa->__set('tarefa', $_POST['tarefa']);

		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		if ($tarefaService->atualizar()) {
		 	header('Location: todas_tarefas.php');
		 }
	} elseif ($acao == 'remover') {
		$tarefa = new Tarefa();
		$tarefa -> __set('id', $_GET['id']);

		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		$tarefaService->remover();

	 	header('Location: todas_tarefas.php');
			
	}
	 elseif ($acao == 'marcarConcluido') {
		$tarefa = new Tarefa();
		$tarefa -> __set('id', $_GET['id']);
		$tarefa -> __set('id_status', 2);

		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		$tarefaService -> marcarConcluido();

		header('Location: todas_tarefas.php');
	}elseif ($acao == 'recuperarPendentes') {
		$tarefa = new Tarefa();
		$conexao = new Conexao();

		$tarefaService = new TarefaService($conexao, $tarefa);
		$show = $tarefaService->recuperarPendentes();
	}
?>