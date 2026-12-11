FROM php:8.2-cli
WORKDIR /app

# The flag is injected at runtime by the Adwa CTF platform as FLAG/ADWA_FLAG/
# CHALLENGE_FLAG and/or /flag, /flag.txt, /app/flag.txt.  Do not bake it into
# the image.
COPY src /app
EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "router.php"]
