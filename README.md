<p align="center">
  <img src="art/logo.png" width="400" alt="Laravel-OC Logo">
</p>

# Laravel-OC

Laravel-OC is an open-source WhatsApp API Gateway built on top of Laravel, designed as an alternative to OpenClaw. It integrates with the Evolution API to manage WhatsApp instances, handle message routing, and provide a robust developer toolkit for WhatsApp automation.

## Features

- **Instance Management**: Create and manage WhatsApp instances directly from a Filament dashboard.
- **QR Code Pairing**: Easy integration to fetch and display evolution API QR codes for pairing.
- **Webhook Integration**: Receive messages, status updates, and call events via webhooks.
- **Developer Toolkit**: A clean Laravel-based structure that you can easily adapt and extend.

## Architecture

This application acts as a middle-layer/gateway that controls instances of the [Evolution API](https://evolution-api.com/). You interact with Laravel-OC via Filament, and behind the scenes, Laravel communicates with Evolution API.
