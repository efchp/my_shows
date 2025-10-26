<html>
    <head>
        <meta charset="UTF-8">
        <title>沃效乐</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <link rel="icon" href="/favicon.ico">
        <style>
            * {
                padding: 0;
                margin: 0;
                text-decoration: none;
            }
            
            body {
                height: 100%;
                width: 100%;
            }
            
            .head {
                height: 50px;
                width: 100%;
            }
            
            .head .item {
                display: inline-block;
            }
            
            .body {
                display: flex;
                width: 100%;
            }
            
            .body .left {
                width: 500px;
            }
            
            .body .left .message .item {
                display: block;
                color: white;
                font-size: 20px;
                padding: 10px 10px 10px 30px;
            }
            
            .body .left .contact .item {
                display: block;
                color: white;
                font-size: 20px;
                padding: 10px 10px 10px 30px;
            }
            
            .body .right {
                width: 100%;
                text-align: center;
            }
            
            .body .right .item {
                display: inline-block;
                width: 300px;
                height: 210px;
                margin: 20px;
                border-radius: 10px;
                background: lightgrey;
                
            }
            
            .body .right .item img {
                width: 300px;
                height: 180px;
                border-radius: 10px 10px 0 0;
            }
            
            .body .right .item div {
                font-size: 20px;
                line-height: 30px;
            }
        </style>
        <script>
        /*
            //定义生日
            birthday = new Date(2007,4,4,0,0,0);
            
            //获取年龄
            function getage() {
                //定义个本年生日
                birthdayNowYear = birthday.setFullYear(Date.getFullYear());
                //对比当前时间与本年生日的前后，以确定当前时间的上一个生日和下一个生日
                if (birthdayNowYear.getTime() >= Date.getTime()) {
                    birthdayLast = birthdayNowYear.setFullYear(birthdayNowYear.getFullYear() - 1);
                    birthdayNext = birthdayNowYear;
                } else {
                    birthdayLast = birthdayNowYear;
                    birthdayNext = birthdayNowYear.setFullYear(birthdayNowYear.getFullYear() - 1);
                }
                //获取上一个生日和下一个生日的差值与当前生日与上一个生日的差值做除法，以获得小数点后的数（此计算方式可忽略平年与闰年的计算）
                brithdayFloatDifference = (Date.getTime() - birthdayLast.getTime()) / (birthdayNext.getTime() - birthdayLast.getTime());
                //获取小数点之前的数，并与小数点后的数相加，即为精准年龄
                brithdayIntDifference = Date.getFullYear() - birthday.getFullYear() + brithdayFloatDifference;
                return brithdayIntDifference;
            }
            
            document.alert(getage());
        */



//（2025年10月26日 22:34）上面注释掉的是我写的，这是我第一个写的这么长的代码，而且完全独立书写，虽然写的没达到我预想的效果，但基本上与下文kimi的修改的基本一致，而且思想也很独特，留下来做个纪念




            // 定义生日（注意：月份从 0 开始，4 表示 5 月）
            const birthday = new Date(2007, 4,4);
            /**
             * 返回精确到小数点后 6 位的年龄
             * 例：16.734264 表示 16 岁且已过完今年生日的 73.4264%
             */
            function getAge() {
                const now = new Date();
                // 今年生日
                 const birthdayThisYear = new Date(birthday);
                 birthdayThisYear.setFullYear(now.getFullYear());
            
                let lastBirthDay, nextBirthDay;
                if (birthdayThisYear <= now) {          // 今年生日已过
                    lastBirthDay = birthdayThisYear;
                    nextBirthDay = new Date(birthday);
                    nextBirthDay.setFullYear(now.getFullYear() + 1);
                } else {                                // 今年生日未过
                    lastBirthDay = new Date(birthday);
                    lastBirthDay.setFullYear(now.getFullYear() - 1);
                    nextBirthDay = birthdayThisYear;
                }
                // 已过比例
                const ratio = (now - lastBirthDay) / (nextBirthDay - lastBirthDay);
                // 周岁
                const years = now.getFullYear() - birthday.getFullYear();
                // 如果今年生日还没过，周岁要减 1
                return (birthdayThisYear > now ? years - 1 : years) + ratio;
            }
            function updateAge() {
                document.getElementById("age").innerHTML = "年龄：" + getAge().toFixed(10) + "岁";
            }
            setInterval(updateAge, 50);
        </script>
    </head>
    <body>
        <div class="head" style="background: lightblue;font-size: 30px;line-height: 50px;color: white;">
            <div class="left" style="display: inline-block;">
                <div class="item">
                    首页
                </div>
                <div class="item">
                    项目
                </div>
                <div class="item">
                    评论
                </div>
                <div class="item">
                    友情
                </div>
                <div class="item">
                    统计
                </div>
            </div>
            <div class="right" style="display: inline-block;float: right;">
                注册/登录
            </div>
        </div>
        <div class="body" style="background: white;">
            <div class="left">
                <div class="title" style="text-align: center;margin: 20px;border-radius: 10px;background: lightblue;">
                    <img src="logo.png" class="logo" style="width: 80px;height: 80px;border-radius: 50%;border: 1px solid grey;margin-top:20px;"/>
                    <div class="name" style="font-size: 30px;color: white;font-weight: bold;padding: 20px;">沃效乐</div>
                </div>
                <div class="message" style="margin: 20px;border-radius: 10px;background: lightblue;">
                    <div class="title" style="font-size: 30px;color: white;font-weight: bold;padding: 15px;">
                        信息
                    </div>
                    <div class="item">
                        生日：2007年5月4日
                    </div>
                    <div class="item" id="age">
                        年龄：1314521岁
                    </div>
                    <div class="item">
                        大学：沧州交通学院<a style="font-size: 10px;">（软件工程）</a>
                    </div>
                    <div class="item">
                        高中：石家庄市第二十七中学
                    </div>
                    <div class="item">
                        初中：石家庄市第五十一中学
                    </div>
                    <div class="item">
                        小学：西兆通小学
                    </div>
                    <div class="item">
                        幼儿园：星河幼儿园
                    </div>
                </div>
                <div class="contact" style="margin: 20px;border-radius: 10px;background: lightblue;">
                    <div class="title" style="font-size: 30px;color: white;font-weight: bold;padding: 15px;">
                        联系
                    </div>
                    <a href="https://qm.qq.com/q/IZKvmI0fiE" class="item">QQ：沃效乐</a>
                    <a href="https://qun.qq.com/universal-share/share?ac=1&authKey=z7duZEo5LwxMfht12usuuId%2F6%2FtfjedtpYs3IFHOtfVL4%2BZsSbkUYExIjo%2FsQY80&busi_data=eyJncm91cENvZGUiOiI3Njc3MzM1MzQiLCJ0b2tlbiI6IlBRRHFCZGc4N1FLMjgwRFBGdUE2N3doUXpqTVIreEdTeWtqUUI2TkJuS2o0NjJJVmw1S1UyZWpZU0N0amptOWwiLCJ1aW4iOiIyMjI2Nzg3NTQxIn0%3D&data=Qh5R4dNPxP_j1Azs-BAUmTJfMPvuUWjF-mz0-fpryJlxoGPMhVoMIVNnffUkmay-iqTKWOwS-5FDnZchUY2JRA&svctype=4&tempid=h5_group_info" class="item">QQ群：第四世界不正经群聊</a>
                    <a href="mailto:efc_hp@163.com" class="item">邮箱：efc_hp@163.com</a>
                    <a href="https://github.com/efchp" class="item">github：沃效乐</a>
                    <a href="https://gitee.com/efchp" class="item">gitee：沃效乐</a>
                    <a href="https://blog.csdn.net/weixin_66381188?type=lately" class="item">CSDN：沃效乐</a>
                    
                </div>
            </div>
            <div class="right">
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
                <div class="item">
                    <img src="aaa.png"/>
                    <div style="font-weight: bold;font-size: 20px;color: black;">
                        你好，世界
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>