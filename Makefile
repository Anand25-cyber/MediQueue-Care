.PHONY: all

all:
	@test -f public/index.html || (echo "Missing publish entry point: public/index.html" >&2; exit 1)
