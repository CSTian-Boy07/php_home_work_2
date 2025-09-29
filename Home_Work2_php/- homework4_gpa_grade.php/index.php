<?php  
$marks=1.00;
if($marks>=80 && $marks<=100)
{
    echo "Grade: A+";
}
elseif($marks>=70 && $marks<=80)
{
    echo "Grade: A";
}
elseif($marks>=60 && $marks<=70)
{
    echo "Grade: A-";
}
elseif($marks>=50 && $marks<=60)
{
    echo "Grade: B";
}
elseif($marks>=40 && $marks<=50)
{
    echo "Grade: C";
}
elseif($marks>=30 && $marks<=40)
{
    echo "Grade: D";
}
else{
    echo "Grade: F";
}

?>