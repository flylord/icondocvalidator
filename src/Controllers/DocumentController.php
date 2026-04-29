<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Attributes\Route;
use App\Repositories\DocumentRepository;
use App\Repositories\ValidationResultRepository;
use App\Services\Auth;
use App\Services\DocumentValidator;
use App\Services\TenantRuleResolver;

class DocumentController extends AbstractController {

	public function __construct(
		private readonly DocumentRepository         $documentRepository,
		private readonly ValidationResultRepository $resultRepository,
		private readonly TenantRuleResolver         $ruleResolver,
		private readonly DocumentValidator          $validator,
		private readonly Auth                       $auth,
		public readonly string                      $templatePath
	) {
	}

	#[Route('GET', '/documents')]
	public function index(): void {
		$tenant = $this->auth->tenant();
		$documents = $this->documentRepository->findByTenantId($tenant->id);

		$results = [];
		foreach ($documents as $doc) {
			$results[$doc->id] = $this->resultRepository->findByDocumentId($doc->id);
		}

		$this->render('documents/index.php', [
			'documents' => $documents,
			'results' => $results,
		]);
	}

	#[Route('GET', '/documents/submit')]
	public function submit(): void {
		$this->render('documents/submit.php');
	}

	#[Route('POST', '/documents/validate')]
	public function validate(): void {
		$tenant = $this->auth->tenant();
		$title = trim($_POST['title'] ?? '');
		$content = trim($_POST['content']) ?? '';
		$metadataJson = trim($_POST['metadata'] ?? '{}');

		if ($title === '') {
			$this->redirectWithError('/documents/submit', 'Title is required.');
		}

		$metadata = json_decode($metadataJson, true);
		if (!is_array($metadata)) {
			$this->redirectWithError('/documents/submit', 'Metadata must be valid JSON.');
		}

		$document = $this->documentRepository->create($tenant->id, $title, $content, $metadata);
		$rules = $this->ruleResolver->resolve($tenant->id);
		$result = $this->validator->validate($document, $rules);

		$this->resultRepository->create(
			documentId: $document->id,
			isValid: $result->isValid,
			errors: $result->errors
		);

		$this->render('documents/result.php', [
			'tenant' => $tenant,
			'document' => $document,
			'result' => $result,
		]);
	}

}