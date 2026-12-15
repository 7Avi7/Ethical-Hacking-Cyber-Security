
<?php
//$textbox1 = admin' union select #

Select * from accounts where username='admin' union select #'


Safe:
->prepare(Select * from accounts wherer username = "'$admin' union select #'")
->execute(array('$admin' union select #'))


?>
