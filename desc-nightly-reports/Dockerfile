FROM python:3.12-alpine

RUN apk add --no-cache bash \
    && addgroup -S reporter \
    && adduser -S reporter -G reporter

WORKDIR /opt/desc-reports
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY bin/ ./bin/
COPY src/ ./src/
RUN chmod +x ./bin/run-nightly.sh \
    && mkdir -p /var/reports \
    && chown -R reporter:reporter /opt/desc-reports /var/reports

USER reporter
VOLUME ["/var/reports"]

ENTRYPOINT ["/opt/desc-reports/bin/run-nightly.sh"]
