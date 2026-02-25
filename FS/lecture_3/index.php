<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment_form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="">
        <h1>Payment Form</h1>
        <h2>Card inforamtion</h2>
        <p>Name: <input type="text" name="name" required></p>
        <fieldset>
            <legend>Gender</legend>
            <p>
                Male <input type="radio" name="gender" id="male" value="male" required>
                Female <input type="radio" name="gender" id="female" value="female" required>
            </p>
        </fieldset>
        <p>Address: <textarea name="address" id="address" cols="40" rows="2"></textarea></p>
        <p>Email: <input type="email" name="email" id="email"></p>
        <p>Pincode: <input type="number" name="number" id="number"></p>
        <h2>Payment information</h2>
        <p>
            Card Type:
            <select name="card type" id="card-type">
                <option value="visa">Visa</option>
                <option value="mastercard">Mastercard</option>
                <option value="rupay">Rupay</option>
            </select>
        </p>
        <p>Expiration Date: <input type="date" name="exp_date" id="date"></p>
        <p>CVV <input type="password" name="password" id="password" required></p>
        <input type="submit" value="pay now">

    </form>

</body>
</html>