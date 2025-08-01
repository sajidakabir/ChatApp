<?php
    session_start();//starting created session
    include_once "config.php";
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    if(!empty($fname) && !empty($lname) && !empty($email) && !empty($password)){
        //let's check email is valid or not
        if(filter_var($email, FILTER_VALIDATE_EMAIL)){//if email is valid
            //let's check email is already in the database or not
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
            if(mysqli_num_rows($sql) > 0){//if email already exists
                echo "$email - This email already exist!";
            }else{//let's check user upload file or not
                if(isset($_FILES['image'])){//if file is uploaded
                    $img_name = $_FILES['image']['name'];//getting user updated img name
                    $img_type = $_FILES['image']['type'];//this temporary name is used to save/move file in our folder
                    $tmp_name = $_FILES['image']['tmp_name'];
                    
                    //let's explode image and get extension like jpg png
                    $img_explode = explode('.',$img_name);
                    $img_ext = end($img_explode);//here we get the extension of user updated image file
    
                    $extensions = ["jpeg", "png", "jpg"];//some valid image extension we have stored them in array
                    if(in_array($img_ext, $extensions) === true){//if user uploaded image extension matched with any array extensions
                        $types = ["image/jpeg", "image/jpg", "image/png"];
                        if(in_array($img_type, $types) === true){
                            $time = time();//this will return current time
                            //we need this time cause when user will upload a image in folder the name and time together will be unique
                            //so all the image in the folder will be unique
                            $new_img_name = $time.$img_name;//moving user uploaded image in our particular folder
                            if(move_uploaded_file($tmp_name,"images/".$new_img_name)){//if user uploaded image move to our folder successfully
                                $ran_id = rand(time(), 100000000);//creating random id for user
                                $status = "Active now";//once user signes up his status will be active now
                                $encrypt_pass = md5($password);
                                $insert_query = mysqli_query($conn, "INSERT INTO users (unique_id, fname, lname, email, password, img, status)
                                VALUES ({$ran_id}, '{$fname}','{$lname}', '{$email}', '{$encrypt_pass}', '{$new_img_name}', '{$status}')");
                                if($insert_query){//if these data inserted
                                    $select_sql2 = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
                                    if(mysqli_num_rows($select_sql2) > 0){
                                        $result = mysqli_fetch_assoc($select_sql2);
                                        $_SESSION['unique_id'] = $result['unique_id'];//using this session we used user unique_id in other php file
                                        echo "success";
                                    }else{
                                        echo "This email address not Exist!";
                                    }
                                }else{
                                    echo "Something went wrong. Please try again!";
                                }
                            }
                        }else{
                            echo "Please upload an image file - jpeg, png, jpg";
                        }
                    }else{
                        echo "Please upload an image file - jpeg, png, jpg";
                    }
                }
            }
        }else{
            echo "$email is not a valid email!";
        }
    }else{
        echo "All input fields are required!";
    }
?>