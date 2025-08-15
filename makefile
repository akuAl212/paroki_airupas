APP_NAME=airupas
DOCKER_USER=tinarsaun
VERSION ?= dev
IMAGE_NAME=$(DOCKER_USER)/$(APP_NAME):$(VERSION)
PLATFORM=linux/amd64

build:
	docker buildx build \
		--platform $(PLATFORM) \
		--tag $(IMAGE_NAME) \
		--push .


# 