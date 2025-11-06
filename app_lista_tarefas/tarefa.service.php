<?php


//CRUD
class TarefaService {

	private $conexao;
	private $tarefa;

	public function __construct(Conexao $conexao, Tarefa $tarefa) {
		$this->conexao = $conexao->conectar();
		$this->tarefa = $tarefa;
	}

	public function inserir() { //create
		$query = 'insert into tb_tarefas(tarefa)values(:tarefa)';
		$result = $this->conexao->prepare($query);
		$result->bindValue(':tarefa', $this->tarefa->__get('tarefa'));
		$result->execute();
	}

	public function recuperar() { //read
		$query = 'select t.id, s.status, t.tarefa 
			from
		 	tb_tarefas as t left join tb_status as s ON (t.id_status = s.id)';
		$result = $this->conexao->prepare($query);
		$result->execute();
		return $result->fetchAll(PDO::FETCH_OBJ);
	}

	public function atualizar() { //update
		$query = 'update tb_tarefas set tarefa = ? where id = ?';
		$result = $this->conexao->prepare($query);
		$result->bindValue(2, $this->tarefa->__get('id'));
		$result->bindValue(1, $this->tarefa->__get('tarefa'));	
		return $result->execute();
	}

	public function remover() { //delete
		$query = 'delete from tb_tarefas where id = ?';
		$result = $this->conexao->prepare($query);
		$result->bindValue(1, $this->tarefa->__get('id'));
		return $result->execute();
	}
	public function marcarConcluido(){
		$query = 'update tb_tarefas set id_status = ? where id = ?';
		$result = $this->conexao->prepare($query);
		$result->bindValue(1, $this->tarefa->__get('id_status'));
		$result->bindValue(2, $this->tarefa->__get('id'));	
		return $result->execute();
	}
	public function recuperarPendentes() { //read
		$query = 'select t.id, s.status, t.tarefa 
			FROM
		 	tb_tarefas as t 
		 	left join tb_status as s 
		 	ON (t.id_status = s.id) WHERE t.id_status = 1';
		$result = $this->conexao->prepare($query);
		$result->execute();
		return $result->fetchAll(PDO::FETCH_OBJ);
	}
}

?>