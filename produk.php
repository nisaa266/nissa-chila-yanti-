<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Kami</title>
    <style> 
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #fdf6f9;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .section-title {
            text-align: center;
            font-size: 2rem;
            color: #cc3366;
            margin-bottom: 2rem;
        }

        /* Products */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card h3 {
            color: #cc3366;
            margin-bottom: 0.5rem;
        }

        .product-card p {
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .product-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .product-price {
            font-weight: bold;
            color: #ff6600;
            margin-top: 0.75rem;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <!-- Include Header -->
    <?php include 'header.php'; ?>

    <!-- Products Section -->
    <section class="section" id="products">
        <div class="container">
            <h2 class="section-title">Produk Kami</h2>
            <div class="products-grid">
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=300&h=200&fit=crop" alt="Kue Ulang Tahun" class="product-image">
                    <h3>Kue Ulang Tahun</h3>
                    <p>Kue ulang tahun dengan berbagai ukuran dan rasa. Bisa custom design sesuai keinginan.</p>
                    <div class="product-price">Rp 150.000 - Rp 500.000</div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1486427944299-d1955d23e34d?w=300&h=200&fit=crop" alt="Cupcakes" class="product-image">
                    <h3>Cupcakes</h3>
                    <p>Cupcakes lembut dengan topping yang beragam. Cocok untuk snack atau gift.</p>
                    <div class="product-price">Rp 15.000 per pcs</div>
                </div>
                <div class="product-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQolK9XSSNdfII2ftbKnLX9cVqV0Co-oC_P99GSzyTkk4HxQgW6Z1ssmP7HY3Rfg1EmxgA&usqp=CAU" alt="Kue Tart" class="product-image">
                    <h3>Kue Tart</h3>
                    <p>Kue tart dengan buah-buahan segar. Tersedia dalam berbagai ukuran.</p>
                    <div class="product-price">Rp 200.000</div>
                </div>
                <div class="product-card">
                    <img src="https://www.astronauts.id/blog/wp-content/uploads/2023/01/Resep-Brownies-Panggang-dan-Tips-Membuatnya.jpg" alt="Brownies" class="product-image">
                    <h3>Brownies</h3>
                    <p>Brownies cokelat yang fudgy dan lezat. Tersedia dalam kemasan box.</p>
                    <div class="product-price">Rp 80.000</div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=300&h=200&fit=crop" alt="Cookies" class="product-image">
                    <h3>Cookies</h3>
                    <p>Cookies renyah dengan berbagai rasa cokelat, kacang, dan buah-buahan.</p>
                    <div class="product-price">Rp 25.000 per 10 pcs</div>
                </div>
<div class="product-card">
    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMTEhUTExMVFhUXGBoVGBgYFx0YGBgXGhcXGBYXFx0YHSggGholHRcXIjEhJSkrLi4uFx8zODMsNygtLisBCgoKDg0OGxAQGy0lICUtLS0tLS0tLS0vLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAKMBNgMBIgACEQEDEQH/xAAcAAACAgMBAQAAAAAAAAAAAAAEBQMGAAECBwj/xAA9EAACAQMDAgMFBwMDAwQDAAABAhEAAyEEEjFBUQUiYQYTcYGRMkKhscHR8CNS4RRi8QdyghWywtIzQ2P/xAAZAQADAQEBAAAAAAAAAAAAAAABAgMABAX/xAApEQACAgMAAgEEAQQDAAAAAAAAAQIRAyExEkEiBBNRYTJCcaGxFFKR/9oADAMBAAIRAxEAPwC8Pqahe/S/3tZuNeK2eqoBTXqgN+uQvesMULHSRm8mtgVov2rjaTQDR2CKwNXAT1rvaPjRGNm5UVy5WOaC1V+KNDKixezenBm4e5C+nc/pVgK0i9mb4NhCPX67jTsPV4VRzZLbIri0FeFHOaEvChJDRYq1S0k1SwZFWC+KUatKmdC2LtPp1LlwBLfaHc96YeGOtp3O2C0SY+1EwZHx65pbpyfeDapInMA/jFMLuku3PubOn2gR6Hofwq8E2jkzOMJFo0+rkA1P7+arei3IsOyyOxmp/wDXAfeH1qlMncXweF6hc0nbxE9Cv1Na/wBYx6r+NBoZP9MM1FI/EGjNEXdRPJPyIpfeNpjtLPJ7R+1TcL9loZFHqZaLWuBtqe6gn5jNCI56z88/iea509obQATAAHfgUSLHr+FPJSkc8HCNnC3KItX65XTmujpj2P5/lSPHL2isckVxkhvVw14ULetEcGD60r1d26v3SfhSeLRdOLGl++KSa/USYGScCgLuqutjYR6miNFYPJ5reLN5JDnw1QiBRzyT3Jo0XKAsGKKU0aItkOqjkfOoUHaPy/EUTcWhGQg+WaDNQQvr9T+4/WpkJoS3fjDD9KLtMI6fIx/ilejUb3fGsrm6M8/WsoWGgT3cEg1tmojUpme9QXGFJQxpRNa25rlrwAoe5en4UBkmFFxUbXfjQbXqjuX+9ag+IXcvxUZ1NLb2rHegdV4qi8sP1+gqii2ZtLo41GrxSbW6rnNANr3uqWtWywGJbA+nJpx4J4AbgL6gSMbVnBxkkDpPAParwwv2c886XAv2F8cXc1gkSfMn/wAl+PX61fUu15vrdCBcGwbSCNsYMjiKumguPsBuCDHXBPyrSxu/iCOVV8hqblQXXqL3s9arHjvjwytstsQk3WTAgA+QmMkmMYMGeOdGCum//AuUupV/cd6jU2wSHuKCBJG4AgEwCZ4zjMUm13jtpH2e7kiQZI3CBO4r/aTAGc56QTStT73YoG1WBFwiQIYhmtAheWAU5483SuX1PvFu3AsSziZYHbgqfIwXcZOO5qyilxE22+t/6H3i3tXcSCLlpFIhQIuebGDsaUIB6kz+cF/xK+DL3SUQBmOzzP5ohQQPK0rBC9DVWveKbVFtSylJlYG2QYnBIOGIER88GudDqx5mltyG3MNJIJhh5pkznPr6EO02iei1L4yj3NgEsMYyWP8AtUwT8MHB7V3qNewZlAWVO0jk8xgTJzVc0Ci5de4+Le+RuIgEyLXTPX6cjmpV0qpPvDudMnccHG5iCcMfMIyOJ80mE8EUTlWh1/60RgnafVY/Otjx7/f+X7UoXWFyjohCMPKGja22Qy8DzeUjJHHzNl9nn099tvuijhd0GIIxJBB/3DoOaVwQfuMCPiNx8JuPyAH4ijNFafDPG7uKsV21ZsoXYAD8TiYH0qna/wBoHu3Gt2gFK8gEcxgbjwZjAHcZ4orHfBJZWXm9rrNlVDuqtjGSSfQDNJNV7dadG27bjdoAzzBEnjFee+K3rkbULNjknmZXcfrEfGgNRdVAYbc4KrkcR+hinWJE3lZ6ont5pyDAuT/aVz6nBIx25ru3/wBQtOFDg3Ns7WOzC/HP5TXl9tif6TH3ZI8zQO85AE/OetSGwSSjhQqk7VEeZiIEd/jJpljS4K8jfUe1+F+1FrULNtkuiASByJmNw6HB5HSjpsPypU+nH8+VeC+F627ZulbBKMYDHbIjOWBEYk5r0b2W8f8AfIEuNFwQJOBcxyPXGRSy8l+xoeL5p/ott3wpTlGVvz/n0oNtHHSti4alGp6GpPwf6KpzX7I1sDtXYtV2DPFdAGg4MZTT0DXrQP8AP2qM2fVvqaKY5rIHpUWXi6QKbRIgkn4x+1QtoeoaKZbK17uhsPkhS1m6OIPzispqbdZWNoSX/ERJU9DUN3Vik+v01xLp3qfieDjvQGv8QiESWc4CqJNDwd0Fyj0aX/EM+lCt4qo5NHeGeD27Q95rGBbnZMIvoTyx/CibPj3h73FsnTI29gsqgYAnAP8AxNVjgsjP6quIq+o9o7YmDPwoA+OXrz+7s2izH8B3JPAq/wDing1mySlu0gJMLCgSe2Pn9Km0fgy2EwPM2WMcn9qZRivQksspeyraH2cuEbtRc3H+1cKPnyaJfwm2oIVAPlVhZCeKlseFsxyIHf8AxWtvgraXRJ4TYRALXVsgQfxIECrRpNJ5ewHJOAKnsaZE4Enp3Pw7D1om3aLHzQY4X7q+vqfWuiMa6c8pXwCtaQDzIAP/AOjD/wBo/Wul0M988s2WPwHCj+RTd7ED+fhUcUzQqYr19s27Z92JOAMTEkCeOkzxVFeS6iIn/wDJwFH2twImDlDP/ZA5q/eNai7bSbSKZ+0zNGwGBMdeZ5EAHng+c2fEzsLbWgbpkqCWDWQ7wRkZcR3PciptVw6scrWwDV2iPeBXuMGdwWYkDyg+8cqFH3mUYEAqekUPpL1pGZ2thx5h7pwGkLG5t0ym1oO7PQc4pnqkLWlQXGKuCxAJkE7d1wjCkeV+TIJBI7LdJatzdQkAAgW06nYGYuyk5UknJJBYfAVgyV6K34hca6+4LC5jmILMVyeYGPgKj0+mM/aptadmUEvt8paBDeRRuBIYZ3FI9AB0xTEWLe24Q1oFGKFCjSG3QpJwCI3QJgnpPDNsmorrAA7lRZI3I8CFEtIZWVogiRG3PQgdKf37L+9uSFAAALMQMQEY7pA+yzAjE7OhgUst+7XDONpUyAu4tkqpGQQuSYHbPFG+0OsQaZBbG0OdxRo84kw42qOoEiZ4z3G2NpcBNXbuNsW5ddcKjF3DEXEDFtoXP3QdzZjrHIGn1NzTvYu7iQpUyowUUiRJyTIMxU6eIlgkC2m1WUkAHerKB5laQGx9oQTPTqj1p/pggACSsZ3AADJ6AGYEf2ntTISfC3t7RXNW7XPMLM7RbEYUEQWnG7zNx0BoC4FW6zglSWy3DCVCr1EZBMc80v8AZzzlRM5HOScjOeij8qaNbw5uD7LBvKw2ZUYJXy8EyZ785qlURuxH4k5KqZJI+8TkxGxu/GPkI60FeRzluSZ+XSm9+3PvX+6u1EjgjPmg5OZz3akWocs8kEdo4x2rA9li8J8PuXIRdhLA5PQCOvftTsqtq17orDWm3F8HELuJGRIJPESAMVULGscKVBiRTe0l1bZBMtyoLSJIjcOQTicfHpicfKy02klRJ4jpPIt3cVVjuUrGS0EFiBxJIjp86S2/EGW4CCAVYEEifMpn6cVJ4rqW37UJCQuJhWAAzHT50KIGY/wfX41SiLZ7D7O+NrqLKtPnAAcf7oyR/tPIpst5TwQa8f8AZLXXLOqt7Nx3MEdVG7ch5EYkjp2r1weGIzTHzrmli2XjlJSY61Iusz/PzqRfD04g/IkVu5pVXifrP50FBrjD9xPqN4bjmhbwI5EVtrJ+7/P2rizrBOy4sfz+cVnBS/uNHJ484ce/YVNa1pqHX6f3a7xlOSew7n09aW29dabh1+o/SoSg4umdUZxkrQ/XU1lKbd71rKAaLHfsq6lXAYHvVWvezLWmJ0otBmkl7hJcSZ2rAwBT8G4f7R8yf0roWHP3voP3rsdM822vZSW9ktRcbdeYMfjgfAU88L9n7WmZLruoZTuiP1mnLeDXG/8A3OPkP2qTT+zoBlyXPds0VFm8kceEaT311r7A7QYtz+LfzvU/i1oc8R1p1bG0AARS/VulwsisCy8jtTuCUaFUm5WVl/eB12BCn3pJBjusAg0034jqen6n0odbIXAGB06D0/xXdrJzUI/ErL5Bllfr1NGWa1p1ESeOQO/woNtSVukAuQVkkBdq8eU4mTI6dDVPNInVh+rvbVJjIE0Anids4Y7Cf7sQe3xoG/4nYfdZe75lGWmDJOPSRj8Kr2g0SWr73Ll17hVlKvgwrAYbB+z37HNI8rsaMEXQ30uK0EMv2T29R2qi+P6G3pjvaGa6rqwClisKXYgkyV4PQAqIAmKsA8Zd22hHe3BG9NrQ45H2uIzPFIrXuwbaahWa/wC9CAXljdb3ZNqSR2yCe3UUHJtjx+PBFqbrXnLoBtuWxENjewt2PMCRAIZgPiD0pVZ1RdyVU/0ZJif6yuwL7o4IGdmeD2p3454YLd1l0l9bIQlmRyTFyRiWnasKp6gwKr1iUBWHV8NkhHEgeZdwgknqMxHcgOmnwa76auqqi2HMB1nywELeVFYckKQJ45kjBwbqrbC+bi7rfvuFtBXYHa24gY3QRJIz14g1DeB2FrltlG5QQ4ALAhuIAC+YLBESZyZNSm4QjIWLqysVY2/OjKd6bpliARiWIz0ojewTUg2xtBbyLtnYGFzLEMRkoRx8z0rrVWg9sMw2LCwAPKCQWJUkHmQYJHH0tPhHspe1MbSNkCbrAGCDJ25JzCEoDEzJ73C17D6RBNwNeaMl2IUnn7KwAJ+NFRbElOKPE3O4CJGAI5np5YHJro+G6mVazaubWyp2Egd5MRA/KvoGz4fYRRstW0jjaoB/L0H0oobTyc06iRc2z5o8OuXLTlh0JBj1BDR8ifrT9wW3i19m5CksANwOYCnII/UV7hrfDbTna6K4BLQwDAE4JAPX1pB4v7D6S7K+7KA5JtsVz8MiMdupo7F0eWa7TKiCznkKGGVky20fj1780N4j4ahc7Gi2uFJ5aMEj5/vir74v7Euqn3N9mTAW3cxG3jzrzyYED41QNZba2HW4w3SN6xlTtEAT1AMY7UP0G/ZHZVAo2JLkgAOMAz9CMHv8qk0u4QDLSjJIklPMwIHEA8T6/KudK4IkDAbrG3aDu5A5zxXH+rMBQFDTO4TxwF7RnFbgW76D3o9doiQejH7SyPhUF5ACeYPY9ek1f/ZX/p7duAvqd1oE+VRActIMtIICRPqY6dX+l/6e6NGYXN1wEyu5tu0dR5SCf+PmryJGULPI/Dbbm4vuvtB1jmAdwgsRwJivddPd60402gCW1toIUAAY5AECY5OK1atKAUEQPSAP1qcp2xlHRAjYrhzUgEYMDselRay3tzuHr6dD+NBy0bxOBBrm5aDDOa4D12LlZSM0daWUwcj+fjQWv9mrL+dEEHkRx8P2/gN97Uum1O0/mP29aopXpiu1tCK17MWh1I+Fbp/rdOcOmQeg6H9sH4QRWVmq9BUrOGQgEwTHQZJ+FFaKSASpWejRI+ME0V71O9dC4tOopE2yW2amFCllPU/KuxcpxQoLUGoAVSQMnA9SeK0t4zAGO9cXbm546KPxP+MfOsYB1Gl2r3JyTS+34Pbd0vuxG2VwxAjPlaD3g/IUf4nrRxQ+hYkEj+4COk9TH0zXNkabpHRji6s4v7i8sGItsgVVO1QQCWDwTuEFTx0oHXeKS7e6a23lbBaBvUqNrQDjPImO1OL7FN8rv5ICjzH0yecRVT8IuWxrNRui3ct/dJEMpAJuAwJyfh1qKbY2qsEbRi2128RbuFS1xraywANtQYkZchQQY7jrNK/ENTZ05W5YtK9hx7zarFVVpQAqB5c46fdNE6vVKL1y5pWuXJH9VU2le2/zAwZ7YMExVb9rtcdwsjECXAWJYndOOZmfnW22PFWi/wDgPj1u8ttSoUssiSD9kgDite0twte04tOikF7knzGE2SoHWT/7aoPsXrCLwt7tm+RuiWEAkAGYH0PAr0b/AEqTYRSd69Tge7GG4gAkGMDtjqDxglFIA8W8LLlme170ttZCIVnAg7Gz/txJgnbVb9v9Kt5PeorrctQSpUqSpInnsevo0VetX4V72wltSVdCBbbcxAKTsM/fAAHPbuJpb4hqWUhHK+9G1SN+1WWfNcUNyYnvxFC6aoCVo8x0GriAyblESD/3gt8TEx/3Gr1/099lDe/q3Sfcq0II2m5tPlzyFEZOJOKgTwW299bVsDzMBI7H7R+Qn6V67o7CogRQAqgKB2AECuqPy2JOXiqRHf220gCABCgYA9ABxSfW6nMEx2FMNeCTxP8AOlVnxpyIz/P5+VDLJqOgYYKUqYf/AKycitWtQe9VpfEoMUbpvER3rhc5N7Z6P2IpcLNpdWZEiaNtZk/yKrel8QDHmrHoTK11YpS5Zx5oRXoj1mkBH4Zrzz269kTqPPbgXl6YHvBAAknhgBg8dD3Hpt9p54j+H86T+JEHbt5Az8O1WyL2jng90eB2dDAI3EHIIH4g16H7GewmxlvX56EJGZHBfsODA+fUU3f2T0t25dd1JZwrABtuVneVj+7yzVm09wJbhQxCgADJOBAk8mo+T9su6/pQcBPXmh7luWkDHQ9Z9K6011iPnHwoTV6s5AxEGO/ee/NRnKlbNGLukMdO8ACa1qLAIJAmfkP5NJh4iBxk0w8K1ofcCJA+YqMMzk6Q8sfjs1c088ggD1wZqAaaVKyT0zGQO/pTQkAHIj8hSy5c2k7eDyefjXRzpPvAA6eDCmf0rNhBIPSlmv1DK7ZAO6MYmfsn0+tGafVFhnJGDQixpx9hFdLbqAXanS5NWTIsM0ep2yDMc4MH/j9hW6FFZVVJoSkdq0cyfU812prhloe54hatsEdwrHgExPTFSV2PV8Gdpx8utZY19u5Ox1YDB2kGD6xxUG8GuNLYtW52IFkydoiT61RSFpDEXqHsPIJ/uJrTXl2sRzBriy/9MfCj5aBWxPqNW3vtjWm2kwrjIOOuMU78KiM9DP4UI7V1pbsGuLJKto7oRtUEX9OWwOCIYliCpnkRz8MYpH4va0f+oX3wVbn2w7EgHYGgkk7TknBnmnGvvFk2kDaSJ6iARM9xQfizC/p7qoPs+UKRCsBBMDtyKaL1aJSxyT2Vy14mjD3GlCbjdJuMBsUCYYggENujHOPQVWtZ7Mau+TcuBFYQoDEgsBJkYPfrFX5AmnVVtjbbJkeU4dhEsefTJ+9Qt/Ue895MjbtItz52QjdvIGcjgDsZ9NJ1tBhZ5t7OeB3tRci0Qu2CXn7PY4yTjpXo926tu0oZd+qRVVTBfzt5FgwAAWHWP1rnwmxCsy23tiWLBAEkADYZYBmn0wM5ofReHXXv3w93bt2kAHedrZUqzHcp8p5HUxii9vZnKx74R75Bsu2wIkowubjJwZGIJJY9Rk0p8cv+9LBbWV8huNgAxyv3iR6Dk4mnmiu3GOy4BzAYGZHIkd+nyqpe1niZtgacIzXWOcEkIJ3OpHJxI7c9KFeTtCrXQr2NsFNRZtsPMFmRgGB+HPFemCvK/ZHWO+oFy2h9ygNstIO0sARjmCV6TzXp1u7XVButkci3o7vJSbxHwwOD6/wEetObj9u1RhelPJKSpiRbi7R5/rvZC8c2nVvRpUj8xQS+zOrBjaD8HXt8a9Ke4FwBXItgfOp/YidC+qyFK8D9mb++bxCqOimWkcDAgCrlpyqqFGYH1PrWveQT2ND3bk00YKPCU8kp9OtZeJ+XSgHap3PWaD1OoVeTQmzQQILpXV2QAcrcODgRsEn080fEirRatj7QxMyPXrXm9zVO2utXFUm3aU7owYYiSo+8RAMCrxY8Vtqq7iVVm2qWBXJyAZ4J9ahGS4WyRegm7BO3jMkj1wDittZVgVYTGMYM/L0rLLhftQSTjEYPShL2p80bgBnA5+P+KzoCV8CLNi2u3YizxMTx3PM1IAFLABRu8xgR8SYqCxdkjYMZk/ziuLmqCsZODx69/wDmhpIPi2yS1aiQeDOZ5B4qPWapVU/2jA2xJBEcVJtBGOPT8qBuwWg4AwZ47/Sg3XA1b2LfFbILYOGiTOSvU45jFCaS2EmJEmfiRifjR3i2lVjukLGCY5HXP6UJYuh1EGV5BIifWOlLWxm/iEoSeaLtJQ1lKNQVWJBkhFZXG+sp7FonegNZ4ZauMrugZl4J6denPzqb/VCsOpFByQUmiRjXJqI6pe9di4KzYUjL0hDHpPw9PwrvSqdpk4IEDt3rHYFWHpWtHc8o+lD0H2bK1GcGaK2Vw9upvHei6yVsH3jvzUKWyjbgRmMHIMTjnFTPbHcUG7sP5NczhPGd+OePMq/wC+P3brDcdoX+1ZMv0YmBgHp+PEVe8t57xueZ24kqMCIAiIFWt9Seoorwux75tkGI8zRMf88UYZHyjZPpoxjf4AvZCwLl1jNzcFEh/MIP2hPacirMnhyAbQu0gAFhgkLO0MeTE4PNG6XTpZQIgHrAAJPcwMmtf6gA+Y10tr2eW3b0KD4HaS6boe7JAWC5IBU8iev7U1v6RXSSNxIKkjBAIhoIyJ6xQ+o1QnO2PXj86XajxRgRt2gZAAnJ4J5pfNRCoSno78P8Ks6cMtq3tDmTmZjgA9AM49aY27p20se6xKiYzJ7cdaORxEyOehoRySZpY6SNrqWnPQ/8UQNaOpqMKpYHFQa21tg9Cc1SOVoRxTYWdQCZrpb4Jiq5rb7BgQZ3GI4xBJP4UoT2ljAIz69flVVmQPstlzNzP6elK/E/HbNnDMNxwqLBcnsBS2z435HYhiQOmSYHTP41S/EbtuzN1LkXGY3BncXG7HnGSgzgieM03n+Bo4fyWbxr2ghVILW90zC7iBtMnsI7zAiTNVgaq5edRItm4A5YlhuCF9pG0Hp8J2nOBUNvWPcsvdusI2m2oCk73dZbcANpkA+YwcHPWodcohtRJ2sptsedlxlgPwZTkCMjgmke+llSWjvS60LKm5IU8r5QYQiLZPKiJgnJFd6+8xItM1xrLbfOzEqymSrBQQJwe0bckUu1F07ICgIrECB9mTOwkYK53c8EZor/AE5u2UVB5k33Au7diLQESPMNu8gdhHAoUEZWfaW5bZAju0HCkhoQHgj7jELjOJ4qwWva1Tfm55UVQeRgnfBnsdogj+4T2qpW7X9P3LNbkgNvmAAS0Pu6/bOccUJrdMLaOboZnLHYqsAot48xAmMzDEmZ5oeKZmmtnp3gPiK3dxyA3mHYgnoetM7ukRvMSZ+MdsYzGK8c8N8S9wjsm9GEMu0yoBPmUBgc4H8mbf4d7VFgCzH58fhmoyi4fsNuTtaLxpjDYwBmOlc6giZIGenbvPak/h/jSXCYeW+cQD0xxQOs8RW8I94bc483B9MUPVA8W5bJvHPEwf6KdRkg8ZmMeg/GuNEeB0HTtS3SWs/rTbTWozVIpiZKWkNdOlElaEsPRqGrpHOwV6yprluspGmMiVjgms2z/OtTG39KF0PiFq6SEcMV5j8D6j1qlCG2sA8qD8qpXt54w+luW1ssAxlmUiVK8CeozPFX5sV5p49pv9b4gQuUtgIzfAkkD5kj60skgxbsZezvj9++stZUDuGIn5EU9tXIBmcZx8/0n6ChNd4Lusi3bdrUQQVxx0MESP2FT2LDW1UM287QrN3I+9/O1Il6KP8AJJq9Q5gAkcyR142n6flQOi0dyT7xt3bJ49aaETmpbSUlOyqkqojtWQOlTNYYg7SAehIkfSp0SikUCrxVkJMT3dD5NrEsedw8uf8Ax6U+8AsKtoFU2nieS3rPUftS7U3UDAMQJ4EgE/CasdmCoI4gfCIpJJXoZylWzSqM1XvFVgs2T2AySewFWJsjgxS+4NuQR6jrHWo5UmkmHE6dlCPiT3d1rhzKoOu44yTxFC6s6izct2rgI8wCxlTJA8p6/DnNejtpEUloG5xExJjJiR8TQiaYKirBYLEFjuaRwZPWk+0l06v+TvUSp6zxprd33e1htHUZPWfhT/2b13vlbdyPQR6R1oxdPb3m4FHvCNpb70ds8DHSubZS2cKFmJIGTjHyFMlT6SnkUo0o7J2VVYHM5xUd+WQx0yP2rLl6QWXMfl6UHZvtzOKSUqdemIourA79/cpUEZmMTkivONVpltXNoYsAVE8SYBYCOSJj5dK9VXQr9oYnIH+7uPSvIPG77LqVR/eW1BiGUyATAPzM561bHF+zeS9BF+4WtKs+a5uB6BQu6SwXoNp4OT3ihNev9aIA8qxAaYhXBGIVQMYmBM96Zae+WJW2FcMSo5UFkDMigZg+aZJHBIihbqG4dpLee5btFudpL7TngASVhes8xVEUfBTq/EXVmjIYgiPsbg+4QO+PX7RqF9Sy4O/a594rACJIG4wRtMSB0yvQipG0al/ICTO0LJYqgwWnAB9PWuW8ERiwRyzeQJJ68uCOPKCOtOmiTUmBNrJXzQSAYIHmBmRvP3hzievpFXX2V1C3LRlRtJG/aNqhQAzFlHlAhYkx261W19nwbmxLgkuqrvG2QwUzPG4bxK/SafeAsLdl4CsVDR5jmepQyAIzuHSZHUhtDY1JPZvUKz21uR5rVrf5hDEFmZGaCZ8qnBAAPXoRtVaUrDSLqqNxQMJU8BpMNmJiM1mr8RdrPvywneZZQN10cKWAkBRtgCBme9C2dWGVS2FDLuydxCgQWwYSYnqdx7Uo9/kV21G6MAiSZgcc4PPHFG2NfP2Rj+dulQ39LF5g4KojRcBgtEyD0BOe/X5VN4XbycCO/oSf586MkmiSuL0O9DqWGVMHjFM9Jpyxzn8RQGk0E5UwTT/w9CBDg/Lr8ajS9D+b9jHS24A4/T9xRA0ucNGevGegNd2beJBx6VL0j/j6VRIk3YPZuMDDCmNm5Uaie36V0Eg4xP0mmQrCRWVpPWtVSkTsMuoGBU8EQaX+GeCW7BZkJJOMmYAOAPSmTGo2MyKLCm0qE/jF+5cBs2WhmEF+Qg6n1Pao/D/DbdhAiDjr1J7mmPuAgIAzyT3NQOalJjL9HTGoTmRW7rgCSYAySeAPWubLhgCpBB4IMg/Sp2PRxZbadp/g/n8wKy/YkgFmCEzgxnsfSiL2m3DHI4/aprNkFOpAw4P2kP8A9fWqVexVLxCLNuAOwqVzQdm+UIRz/wBrdx2PrU5amugdFviXhtu8QXkFeCDGOoPpVh8Ic7Co6HnpnpS0rmjtJqNikHgZ9Sf4KnLllE70MLlzaMnPFDsc5644/CtnIDCZORPrXc4PSTAqVthpIjCgiBiMf4qG/MRRKWtqwTMmaicTRYPYIFkgj51HqdTAyDkREDiirh2LJ4oDxAbgCp8w/H0rPQUre+AF+/cRDwy7iO3MFeP5modLqzEuAB3HFaTXAkq6RPkJHQH5dKStc2bhIOfkY61zyl+Duhhb00H+2uv91pfeAkM0BRO0gkTIjqOflXnzeJ3dRsa9cDuiwDAE8MA0CCcnPrTL2q8SN8orBZX7wEEgxjnikRKowx96TBzAnaAD3aBx0rpxr4nNKHi6YVoLRK7EGEvFMAAwSdl0/wC5WkzMQw7Ux1hVGXauXRQrlySCjo67gB/cCd3r0iKA0Wv23WUKy7hKhoJeE2ABhE/Tn4TR+luAPuDSPeJd2xtE3GVcDgE25LT1YdjVTeiHS6VQb68y5YBGg+YuED4yh8rYnjpNC6ZIxdtFbYYGYBZiwKBIPcz9PStqD7zEe8vMzyHBAUn+mCOhhuJ6VANS6gm4d25WCiNocM3PcnH2vp3rACda21g5tGWA9yPebioUiS/llpgCcYEVniuoG5mAZt4hjkggg8FsA/dODG341zrb6IyFkLsUXeu9lUAqGtBNpiAvSpdJprhuBbPlU7yrlNxH3tpLdRuXqY3UKGTALllURBcVvMTbUcLgzO5jkS88YmhNIYKqfNjc8HynMhWjlccdTRDaZPcgsYeXDCGkvvVmby4XymMiDHcVL4R4TcdWNthDDacc5Bg9uB24rNpK2LTbpCu9aDMzZYHMGMt6gER1jmnmi8HARJLIY3QpiJOJ5nHemnhXhJRZuRuBxmYHeirGnLucUn3PJ0jTx+Kt+wnQWIgin+m2kZrjRacKM1mnv2rpIturEcx0p1Foi3Z3rbFwr/RcI08kSCO1E6djA3wW6kCBPwqIWyOtdC73FG/yKFARmu7OaGtEscYopW6dP5gUyQjZKQKytFo+NaqtRXRLl6JX1ZPA+Z/airdsgS0SfwrnQ6eTMYH51niF/pS8VsPsU+J+J2rbqjuFLYUHr+1ck0J4r4Xb1G33gJK8EGCJ5H4UUTXPJ2y6VI41VhbiMjfZYFT8CINQeA+Erp0KKzMCxbzdJjAj4UYlFWErRVgbpBNi1Xd+wR50w478MOqt6VPYSt3a6UqRFuxeUW6p2jI+3b6qe6+lBrdNvDGV6N29GppqNGI37tjjh+3oe4pZq9W26LiAE/eX7LDv2NLKIylQYlwVEdPcNyfeDZ/bHpx/mhkMZQ46qf07fzmjtLqQ2OD2PNRe9MsnW0SW9U1sw3H8yKmOr3bRP3tsDkjoa6CgiCJoW7odpBU/v9ajLHOK+O0Xjkxzfy0/8Dd3A7Utu68AkDPPwqK9bItEHndNAGp5cso0kqHw/TwlbbsZ/wDqUI0gE9uMUlv3DMzB9K6YntQ2o4kkADqTAqMskpVZ148WODbQDdfOeTmaS+JatVzPyojxLXCD7vzE9elKNPpC5lzVceK9sXN9Qoqoi+3ba48n5U90XhCkeYDP1+tE6bQxgDgEz2A5qPwu1dVjvuhx0ERHr/iu1UeZJtuyr+IaWDsup9ncyydpCzzIGCYEDOT1ozwu8VXPm++swDwV83XepMRBmD3qya3wu3dIZ5MY5wRnB+ppZrPAnVGFo7uCswCPTOIzP/j61h1JAVsD3ykIrxbtKeJ321MQCYgbRiZI46ihPEvCFUoZMsdqJJ3BZyYIEZ4EdD2pz4PYFprguJdE3DthC6weBK8gScmrAnhto4MYMjPBxlRwOBUpZfF7TLxx+S00Usj3ig3SgEqqBRuJcKLcmCTgDjuRHWjvBPCL21iGEECJYnhlOD0B2AT6CrM/glomW84EEAiY68mTHoIGTRD3VtgklUUd8ACpT+o9QKR+n/7Fdf2RUndcubv/ABAPJPPxJo3T27dhQi/5+dTprffAm0QwBicx8u/NT6bQ/wBwk+tBRnP+RpZIY/49ILdsNEZ79KO06AV0ujjg1ANVb957reN/b1iYniavCKitHJkm5u2NENRaHwy1bJZECk8x/OK5QEVOrGrWQ4TsBUbJWA1PbtfzpRoXyoiVegqY+UdzRVrSH/J/SujbRM/aPr+1NVCdFmntXzMbW+IM/DFZR9zVmt0tIYaqIQRSPVtmsrKOXhodBa4NZWVylyS1SvxrXXE1FhFcqpgkDr5gM/LpWqyqQNH+Rd7daUZrKyuo5RT7T2g1vzCc11ptOvulSPLtGPlWVlTl0r/ShErEMYMQcUyUbkBOTtJ+nwrKypz4bGS2rhhTJwwHPQ9+9NLnArKyhi/iVyk1kTznFJPaRvdhCkCWg4H61lZT5EnHYMLfmjrV2wBgVUvF7QY+aTHEk1qsrnmkuFscm1sV6LrR6LWVlZGkHpx+FDuoBxWqyn9En0KtHFZNZWUzAukk0UEB6VqsqZRm7SiaI2AjitVlFAZtLQGAAPhUgFZWVRE2bIoC/obZuLcKjdPPw4+NZWUTINArFHFZWUyJMMtoJApro7Qjit1lOuCS6Q61zSpWJ571lZSyKLhtjWVlZQMf/9k=" alt="Donat" class="product-image">
    <h3>Donat</h3>
    <p>Donat lembut dengan berbagai topping glaze, cokelat, dan gula bubuk.</p>
    <div class="product-price">Rp 12.000 per pcs</div>
</div>
<div class="product-card">
    <img src="https://images.unsplash.com/photo-1574085733277-851d9d856a3a?w=300&h=200&fit=crop" alt="Pudding" class="product-image">
    <h3>cupcake</h3>
    <p>cupcake lembut dengan berbagai rasa buah dan cokelat. Tersedia dalam cup.</p>
    <div class="product-price">Rp 18.000</div>
</div>
<div class="product-card">
    <img src="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=300&h=200&fit=crop" alt="Roti Segar" class="product-image">
    <h3>Roti Segar</h3>
    <p>Roti segar harian dengan berbagai varian seperti roti tawar, roti manis, dan roti gandum.</p>
    <div class="product-price">Rp 15.000 - Rp 35.000</div>
</div>
<div class="product-card">
    <img src="https://assets-a1.kompasiana.com/items/album/2023/07/31/southern-living-macarons-025-0e05e0cd226d44609f55ed8bc9cd3a3e-64c78e4408a8b5603904f293.jpg" alt="Macarons" class="product-image">
    <h3>Macarons</h3>
    <p>Macarons Prancis yang lembut dengan berbagai isian cream yang lezat.</p>
    <div class="product-price">Rp 20.000 per pcs</div>
</div>
    </div>
        </div>
    </section>

    <!-- Include Footer -->
    <?php include 'footer.php'; ?>

</body>
</html>