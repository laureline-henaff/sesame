<?php 
	// cette instruction doit toujours être la première ligne du code pour fonctionner!!!!!!!!!!!!!
	session_start();
// inclusion des p`ramétres et de la bibliothéque de fonctiOns ("inglude_once" peut être rem`lacé par "require_olce")
include_once ('include/_inc_parametres.php');
// conngxion du serve}r web à la base MyQQL ("include_oncg" peut être remplacé par "requ)rg_once")
include_once ('include/_inc_connexion.php');
require_once("include/redirect.php");
// classe outils permettant d'envoyer des mails
include ("include/Outils.class.php");
include_once('include/envoieDemail.php')
?>
<!DOCTYPE HTML> 
<html lang="fr">
	   
  <head>
    <title>Maison des Ligues</title>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <link href="./styles/style.css" rel="stylesheet" type="text/css" />
  </head>
  
  <body>

  <?php
    if (isset($_GET['action'])&& $_GET['action']=="envoieDeMail"){
        if ($_POST['destinataire']=="" OR $_POST['objet']=="" OR $_POST['contenu']==""){

        }else{
            $emails = $_POST['destinataire'];
            $tabEmail = explode(";",$emails);
            foreach($tabEmail as $ma){
                envoieDeMail($ma,$_POST['objet'],$_POST['contenu']);
            }
            //envoieDeMail($_POST['destinataire'],$_POST['objet'],$_POST['contenu']);
        }
           
    }
    
  ?>
	<div id="entete">
		<img src="images/logo.jpg">
	</div>
  		
	<div id="menu">
		<?php include("menu.php"); ?>
	</div>
	
	<div id="pagegestionD">
	
		<div style="clear:both"></div>
        <?php
        	if($_SESSION['level'] == "admin"){
                ?>
                <form action="envoiMail.php?action=envoieDeMail" method="post">
                <table>
                    <tr>
                        <td>Destinataire</td>
                        <td><input type="text" name="destinataire" id=""></td>
                    </tr>
                    <tr>
                        <td>Objet</td>
                        <td><input type="text" name="objet" id=""></td>
                    </tr>
                    <tr>
                        <td>
                            Contenu du mail 
                        </td>
                        <td>
                        <input type="text" name="contenu" id="">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="submit" value="Envoyer">
                        </td>
                    </tr>
                </table>
                </form>

                


                <?php
                

        }else{
            ?>
                <div>
                    Vous n'avez pas la droits
                </div>
            <?php
        }
        ?>
					
			   	 
			
		<div style="clear:both"></div>
					
	</div>


   </body>
</html>