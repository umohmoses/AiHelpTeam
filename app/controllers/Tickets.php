<?php
class Tickets extends Controller{
	public function __construct(){
		$this->checkLoggedIn();
		require APPROOT . '/views/inc/load_models.php';
	}

	public function index(){
		$this->handleRequest( function($isApi){
			if(isSuperAdmin()){
				$tickets = tickets();
			} else{
				$tickets = tickets(user_id());
			}
			$data = ['tickets' => $tickets];

			if($isApi){
				$this->jsonResponse($data);
			} else{
				$this->view('tickets/index', $data);
			}
		});
	}

	public function add(){
		$this->handleRequest( function($isApi){
			if($_SERVER['REQUEST_METHOD'] === 'POST'){
				// Use sanitizeAndValidateData to handle all POST sanitization and validation
				$data = $this->sanitizeAndValidateData($_POST, [
						'ticket_priority_id' => ['required' => true],
						'ticket_subject' => ['required' => true],
						'ticket_description' => ['required' => true, 'sanitize' => 'ignore_tags']
					], $isApi, 'tickets/add');

				if($data === false){
					return; // If data has errors, they are handled by handleValidationError.
				}

				// Save ticket if validation passes
				if($id = $this->ticketModel->addTicket($data)){
					$this->handleSuccess($isApi, 'ticket', $id, 'tickets/show/' . $id, 'ticket_added', 1);
				} else{
					$this->handleOperationError($isApi, 'ticket', 'add', 'tickets/add');
				}
			} else{
				$this->handleInvalidMethod($isApi, null, 'tickets/add', ['ticket' => null]);
			}
		});
	}

	public function show($id = NULL){
		$this->handleRequest( function($isApi) use ($id){
			$ticket = ticket($id);
			if(empty($ticket) || (!isSuperAdmin() && $ticket->ticket_added_by != user_id())){
				return $this->handleNotFound($isApi);
			}

			$data = ['ticket' => $ticket];
			if($isApi){
				$this->jsonResponse($data);
			} else{
				$this->view('tickets/show', $data);
			}
		});
	}
        
	public function mark_as($id = NULL){
		$this->handleRequest( function($isApi) use ($id){
			$ticket = ticket($id);
			if(empty($ticket) || (!isSuperAdmin() && $ticket->ticket_added_by != user_id())){
				return $this->handleNotFound($isApi);
			}
        
			if($_SERVER['REQUEST_METHOD'] === 'GET'){
				$data = $this->sanitizeAndValidateData($_GET, [
						'status' => ['required' => false]
					], $isApi, 'tickets/show');

				if($data === false){
					return; // If data has errors, they are handled by handleValidationError.
				}
            
				$data['ticket_id'] = $id;
				$data['ticket_status_id'] = $_GET['status'];
            
				if($this->ticketModel->addTicketReply($data)){
					if($data['ticket_status_id']){
						$this->ticketModel->updateTicketStatus($data);
					}
					$this->handleSuccess($isApi, 'ticket', $id, 'tickets/show/' . $id, 'ticket_status_updated', $ticket->ticket_added_by);
				} else{
					$this->handleOperationError($isApi, 'ticket', 'update', 'tickets/show/' . $id);
				}
			}
		});
	}
        	
	public function add_ticket_reply($id){
		$this->handleRequest( function($isApi) use ($id){
			$ticket = ticket($id);
			if(empty($ticket) || (!isSuperAdmin() && $ticket->ticket_added_by != user_id())){
				return $this->handleNotFound($isApi);
			}

			if($_SERVER['REQUEST_METHOD'] === 'POST'){
				$data = $this->sanitizeAndValidateData($_POST, [
						'ticket_reply' => ['required' => true, 'sanitize' => 'ignore_tags'],
						'close_ticket' => ['required' => false]
					], $isApi, 'tickets/show');

				if($data === false){
					return; // If data has errors, they are handled by handleValidationError.
				}
            
				$data['ticket_id'] = $id;
				$data['reply_to'] = (user_id() == $ticket->ticket_added_by) ? 1 : $ticket->ticket_added_by;
				$data['ticket_reply_added_by'] = user_id();
				$data['ticket_status_id'] = isset($data['close_ticket']) ? 2 : 1;
				
				if($this->ticketModel->addTicketReply($data)){
					if($data['ticket_status_id']){
						$this->ticketModel->updateTicketStatus($data);
					}
					$this->handleSuccess($isApi, 'ticket', $id, 'tickets/show/' . $id, 'ticket_reply_added', $data['reply_to']);
				} else{
					$this->handleOperationError($isApi, 'ticket', 'update', 'tickets');
				} 
			} else{
				$this->handleOperationError($isApi, 'ticket', 'update', 'tickets');
			}
		});
	}
        
        
}
