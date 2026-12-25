<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
</head>
<body>

    <h1>Workshop #HTML - FORM</h1>

    <form action="" method="POST" enctype="multipart/form-data">
        <table>
            <tr>
                <td><label for="fname">ชื่อ</label></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">สกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                <td><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthday" name="birthday"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="text" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" id="male" name="gender" value="ชาย">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="หญิง">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="picture">รูป</label></td>
                <td><input type="file" id="picture" name="picture"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="4" cols="25"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีเขียว">สีเขียว</option>
                        <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                        <option value="สีเหลือง">สีเหลือง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
                    <label for="music1">เพื่อชีวิต</label>
                    <input type="radio" id="music2" name="music" value="ลูกทุ่ง">
                    <label for="music2">ลูกทุ่ง</label>
                    <input type="radio" id="music3" name="music" value="อื่นๆ">
                    <label for="music3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <input type="checkbox" id="consent" name="consent">
                    <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td="center"><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>

</body>
</html>
