[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![License](https://img.shields.io/badge/License-MIT-777)

# Http Contract

Um conjunto de contratos estáveis e independentes de framework que definem as
abstrações centrais necessárias para implementar servidores HTTP, pipelines de
middleware e tratamento de request/response em PHP.

Essas interfaces estabelecem padrões consistentes para processamento HTTP,
encadeamento de middleware, parsing de URI, uploads de arquivos e construção de
response — seguindo uma abordagem leve, expressiva e prática, focada em como HTTP
é realmente usado em aplicações reais. Em vez de adotar o modelo mais formal
PSR-7/PSR-15, este pacote escolhe intencionalmente uma API mais simples, focada
em clareza e performance, refletindo o ciclo de vida real de uma requisição e
oferecendo um design mais próximo de frameworks modernos estilo express, mantendo
uma estrutura consistente e previsível.

O objetivo deste pacote é fornecer contratos claros, explícitos e orientados a
performance que possam ser adotados por qualquer framework HTTP, microframework,
router ou arquitetura de aplicação modular.

## ✨ Recursos

- **API HTTP leve e expressiva**
  Uma interface limpa e prática inspirada em frameworks modernos estilo express,
  focada em como HTTP é realmente usado em aplicações reais.

- **Pipeline de middleware direto**
  Middlewares recebem Request, Response e um Closure `$next`, permitindo fluxos
  previsíveis, legíveis e fáceis de compor.

- **Handler final explícito**
  O pipeline define `setFinalHandler()` para controlar o fim do ciclo de vida da
  requisição, tornando o fluxo de execução claro e intencional.

- **Contratos simples e reais de Request e Response**
  Sem streams, sem imutabilidade artificial, sem overhead conceitual — apenas os
  métodos essenciais para ler entrada e produzir saída.

- **Transferência de estado entre responses**
  `from()` copia o que a response de destino consegue internalizar — headers,
  cookies e status/body quando aceito — sem tocar em construtores, permitindo que
  uma response mude de tipo no meio do pipeline.

- **Abstração precisa de UploadedFile**
  Metadados fortemente tipados (name, type, tmp_name, error, size), totalmente
  compatíveis com PHPStan nível 9 e alinhados à estrutura real de `$_FILES`.

- **Interface de URI clara e mínima**
  Apenas os componentes que importam no roteamento e dispatch HTTP reais:
  scheme, host, port, path, query e fragment.

- **Agnóstico de framework**
  Esses contratos podem ser adotados por qualquer router, microframework ou
  implementação de servidor HTTP sem impor restrições arquiteturais.

---

## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/http-contract
```

## 🔧 Implementações

Abaixo está uma lista de implementações conhecidas mantidas pela comunidade.

- `stougeiro/http`
  Repositório: https://github.com/stougeiro/http

---

## 🧠 Por quê?

Porque o tratamento HTTP real muitas vezes se beneficia de uma abordagem mais
simples e expressiva do que o modelo altamente abstrato e baseado em streams
definido por PSR-7 e PSR-15. Embora esses padrões forneçam orientação valiosa e
uma base conceitual sólida, fluxos cotidianos de request/response raramente
exigem esse nível de formalismo.

Este pacote usa esses padrões como referência, mas desce intencionalmente alguns
níveis de abstração para priorizar clareza, ergonomia e performance. Ao focar no
ciclo de vida prático de uma requisição — ler entrada, compor middleware e
produzir uma response — esses contratos oferecem uma API estilo express mais
próxima de como desenvolvedores realmente trabalham, sem sacrificar a
consistência e a previsibilidade esperadas de uma interface compartilhada.

---

## 🤝 Contribuições

Contribuições são bem-vindas.
Sinta-se à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
