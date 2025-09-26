FROM gcc:latest

# put all files under /app and build from the subfolder that actually has the sources
WORKDIR /app/Han_Zheng_Lab02
COPY . /app

RUN make
CMD ["./oddcheck"]
