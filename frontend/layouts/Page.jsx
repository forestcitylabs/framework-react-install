"use strict";

import React from "react";
import { Container } from "react-bootstrap";
import { Helmet } from "react-helmet";

export default function Page(props) {
  const { title } = props;
  return (
    <>
      <Helmet>
        <title>{title}</title>
      </Helmet>
      <Container fluid>
        {props.children}
      </Container>
    </>
  );
}
