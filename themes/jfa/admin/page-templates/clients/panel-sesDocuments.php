<?php
global $wp_query;
extract( $wp_query->query_vars );


setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');
$LeCLIENT = get_query_var('LeCLIENT');


?>
<div class="card grey lighten-2 mt-2 shadow-4 rounded-5 overflow-hidden">
	<div class="card-header rgba-black-strong white-text b-0 ">
		<h4 class="mt-1 pb-0 mb-0 card-title font-weight-bold">
		Ses documents
						
						 <button
							  class="btn btn-sm btn-light float-end"
							  type="button"
							  data-mdb-collapse-init
							  data-mdb-ripple-init
							  data-mdb-target="#collapseDocuments"
							  aria-expanded="true"
							  aria-controls="collapseDocuments"
							>
							  	<i class="fa-sharp  fa-square-caret-down"></i>
							</button>
							<button
					          type="button"
					          class="btn btn-light btn-sm btn-rounded float-end"
					          data-ripple-color="dark"
					          data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Changer ses documents"
							data-mdb-modal-init data-mdb-target="#modal-client-add-document"
					          >
						    <i class="fa-sharp fa-regular fa-edit "></i>
						 </button>
		</h4>
	</div>

	<div class="card-body">
		<div class="collapse show" id="collapseDocuments">
		<table class="table align-middle mb-0 bg-white">	          
	        <tbody>
				<tr>
					<td>
						Doc. d'identité<br>
<?php
						if ($LeCLIENT->getDocumentOne("identite") !="")
						{
							echo '<a href="'.$LeCLIENT->getDocumentOne("identite")["url"].'" target="_blank">voir le document</a>';
						}
						else
						{
							echo '<p class="text-muted ts-08em">Aucun document</a>';
						}
?>
					</td>
					<td>
<?php
						if ($LeCLIENT->getDocumentOne("identite") !="")
						{
							$datetime = (new DateTimeImmutable())->setTimestamp($LeCLIENT->getDocumentOne("identite")["timestamp"]);
							echo $datetime->format("d.m.Y");
						}
?>
					</td>
				</tr>
				<tr>
					<td>Assurance<br>
<?php
						if ($LeCLIENT->getDocumentOne("assurance") !="")
						{
							echo '<a href="'.$LeCLIENT->getDocumentOne("assurance")["url"].'" target="_blank">voir le document</a>';
						}
						else
						{
							echo '<p class="text-muted ts-08em">Aucun document</a>';
						}
?>
					</td>
					<td>
<?php
						if ($LeCLIENT->getDocumentOne("assurance") !="")
						{
							$datetime = (new DateTimeImmutable())->setTimestamp($LeCLIENT->getDocumentOne("assurance")["timestamp"]);
							echo $datetime->format("d.m.Y");
						}
?>
					</td>
				</tr>
				<tr>
					<td>Resp. Civile<br>
<?php
						if ($LeCLIENT->getDocumentOne("responsabilite") !="")
						{
							echo '<a href="'.$LeCLIENT->getDocumentOne("responsabilite")["url"].'" target="_blank">voir le document</a>';
						}
						else
						{
							echo '<p class="text-muted ts-08em">Aucun document</a>';
						}
?>
					</td>
					<td>
<?php
						if ($LeCLIENT->getDocumentOne("responsabilite") !="")
						{
							$datetime = (new DateTimeImmutable())->setTimestamp($LeCLIENT->getDocumentOne("responsabilite")["timestamp"]);
							echo $datetime->format("d.m.Y");
						}
?>
					</td>
				</tr>

	      	</tbody>
	      </table>

	    </div>
	</div>
</div>
