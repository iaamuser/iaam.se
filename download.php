<?php
// print_r($_REQUEST);
// header( "Content-type: application/pdf" );
    // double check the above, google it as i am not sure
// echo file_get_contents( 'files/' . $_GET[ 'file' ] );
header('Content-type: application/pdf');
// It will be called downloaded.pdf

header('Content-Disposition: attachment; filename='.$_GET[ 'file' ].'');

// The PDF source is in original.pdf
readfile('files/'.$_GET[ 'file' ]);

