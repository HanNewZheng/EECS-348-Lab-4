# EECS348 Lab 4 (Docker)

## Webapp
```
cd webapp
docker build -t webapp .
docker run -d -p 8080:80 --name webapp webapp
# open: http://localhost:8080/practice4.php
```

## C App
```
cd capp
docker build -t capp .
docker run -it --name capp capp
```

## Push
```
docker login
docker tag webapp YOUR_DH_USERNAME/webapp:latest
docker push YOUR_DH_USERNAME/webapp:latest
docker tag capp YOUR_DH_USERNAME/capp:latest
docker push YOUR_DH_USERNAME/capp:latest
```
