<html>
    <body>
        <h1>This is Demo PHP String</h1>
        <?php
        $str="This is testing";
        print $str."<br>";
        print$str[5]."<br>";

        //string function 
        //strlen()
        echo "Number of characters=". strlen($str).
        "<br>";

        //str_word_count
        print"Number of Words=".str_word_count($str)."<br>";

       // strrev 
        echo "Reverse string=". strrev($str)."<br>";

        //strpos
        echo "position of word Testing = ". strpos($str,"testing");
?>
    </body>
</html>